<?php

namespace App\Jobs;

use App\Models\ExportLog;
use App\Models\ImportLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;

class BackupImportProcessJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $importLog;
    protected $tempPath;

    /**
     * Create a new job instance.
     */
    public function __construct(ImportLog $importLog)
    {
        $this->importLog = $importLog;
        $this->tempPath = storage_path('app/private/' . $importLog->temp_file_path);
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        $importLog = $this->importLog;
        $tempPath = $this->tempPath;
        $importLog->update(['status' => 'PROCESSING']);

        $errorLogs = [];
        $processedTables = 0;

        try {
            $cmsTablesSeq = ExportLog::EXPORT_TABLE_SEQUENCES;

            $allFiles = collect(File::files($tempPath . '/data'))
                ->keyBy(fn($file) => $file->getFilenameWithoutExtension());

            $backupFiles = collect($cmsTablesSeq)
                ->map(fn($tableName) => $allFiles->get($tableName))
                ->filter();

            DB::statement('SET FOREIGN_KEY_CHECKS=0;');

            foreach ($backupFiles as $backupFile) {
                $tableName = str_replace('.json', '', $backupFile->getFilename());

                try {
                    $content = File::get($backupFile->getRealPath());
                    $fileData = json_decode($content, true);
                    $records = $fileData['records'] ?? $fileData;

                    if (is_array($records) && !empty($records)) {
                        $validColumns = \Schema::getColumnListing($tableName);
                        $columnsToInsert = array_diff($validColumns, ['id']);

                        // Dynamic Unique Keys Identify
                        $uniqueIdentifier = null;
                        if (in_array('slug', $validColumns)) $uniqueIdentifier = ['slug'];
                        elseif (in_array('email', $validColumns)) $uniqueIdentifier = ['email'];
                        elseif (in_array('name', $validColumns)) $uniqueIdentifier = ['name'];

                        // individual process row-wise track
                        foreach ($records as $index => $record) {
                            try {
                                if (!is_array($record)) continue;

                                $filteredData = array_intersect_key($record, array_flip($columnsToInsert));

                                if ($uniqueIdentifier) {
                                    // UPDATE unique key (Upsert)
                                    DB::table($tableName)->upsert([$filteredData], $uniqueIdentifier, $columnsToInsert);
                                } else {
                                    // INSERT unique key and ignore duplicates
                                    DB::table($tableName)->insertOrIgnore($filteredData);
                                }

                            } catch (\Exception $e) {
                                // Specific row level error collection
                                $errorLogs[] = [
                                    'table' => $tableName,
                                    'row_index' => $index + 1,
                                    'error' => $e->getMessage(),
                                    'data' => array_slice($record, 0, 4), // first 4 fields for preview
                                    'type' => 'row_error'
                                ];
                            }
                        }
                        $processedTables++;
                    }
                } catch (\Exception $e) {
                    // Table level error
                    $errorLogs[] = [
                        'table' => $tableName,
                        'error' => 'Critical Table Error: ' . $e->getMessage(),
                        'type' => 'table_error'
                    ];
                }
            }

            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

            // Status aur Error Message
            $finalStatus = count($errorLogs) > 0 ? 'COMPLETED_WITH_ERRORS' : 'COMPLETED';

            $importLog->update([
                'status' => $finalStatus,
                'completed_at' => now(),
                'error_message' => count($errorLogs) > 0 ? json_encode($errorLogs) : null,
                'note' => $importLog->note . " | Processed: $processedTables tables, Errors: " . count($errorLogs)
            ]);

        } catch (\Exception $e) {
            // Global system failure logic
            $importLog->update([
                'status' => 'FAILED',
                'error_message' => json_encode([['global_error' => $e->getMessage(), 'line' => $e->getLine()]])
            ]);
            throw $e;
        }
    }
}
