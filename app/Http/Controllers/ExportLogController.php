<?php

namespace App\Http\Controllers;

use App\Jobs\BackupImportProcessJob;
use App\Models\ExportLog;
use App\Models\ImportLog;
use App\Models\PageSection;
use App\Models\PageSectionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class ExportLogController extends Controller
{
    /**
     * Display a listing of the export logs.
     * Mapped to: GET /admin/export/logs
     */
    public function index()
    {
        // Fetch all export logs, sorted by the latest export date.
        // Hum saare export logs ko fetch kar rahe hain, latest time ke hisaab se sort karke.

        $exportLogs = ExportLog::with('user')
            ->latest('exported_at') // Sort by the time the export was performed (sabse naya upar aayega)
            ->paginate(15); // Use pagination for large data sets (agar logs zyada hue toh)

        // Pass the fetched data to the log listing view.
        // Yeh data hum 'admin.export.logs.index' Blade view ko bhej rahe hain.
        return view('admin.export.logs.index', compact('exportLogs'));
    }

    /**
     * Show the form for creating a new selective export.
     * Mapped to: GET /admin/export/logs/selective/create
     */
    public function createSelectiveExport()
    {
        $tableGroups = ExportLog::EXPORT_TABLES;
        $requiredDependencies = ExportLog::CMS_TABLE_DEPENDENCIES;

        return view('admin.export.logs.create', compact('tableGroups', 'requiredDependencies'));
    }

    /**
     * Show the form for creating a new selective export.
     * Mapped to: GET /admin/export/logs/selective/create
     */
    /**
     * Helper method to define static dependencies (jaisa createSelectiveExport mein tha)
     */
    protected function getRequiredDependencies()
    {
        return ExportLog::CMS_TABLE_DEPENDENCIES;
    }

    /**
     * Helper method to clean up temporary directory
     */
    protected function cleanupTempDirectory($dir)
    {
        if (is_dir($dir)) {
            File::deleteDirectory($dir);
        }
    }

    /**
     * Handle the submission of the selective export form.
     * Mapped to: POST /admin/export/logs/selective
     */
    public function storeSelectiveExport(Request $request)
    {
        // Validation
        $request->validate([
            'selected_tables' => 'required|array|min:1',
            'media_handling' => 'required|in:files,data_only',
        ], [
            'selected_tables.required' => 'Please select at least one table to export.',
            'media_handling.required' => 'Please select how media files should be handled.',
        ]);

        $selectedTables = $request->input('selected_tables');
        $mediaHandling = $request->input('media_handling');

        // --- Dependency Resolution (Finalizing the list) ---
        $requiredDependencies = $this->getRequiredDependencies();
        $finalTableList = $selectedTables;

        /*foreach ($selectedTables as $table) {
            if (isset($requiredDependencies[$table])) {
                $finalTableList = array_merge($finalTableList, $requiredDependencies[$table]);
            }
        }
        $finalTableList = array_unique($finalTableList);*/
//        dump($selectedTables);
//        dd($finalTableList);

        // --- Data Export Setup (Temporary folder) ---
        $tempDirName = 'export_temp_' . time();
        $tempPath = storage_path('app/temp/' . $tempDirName);
        if (!is_dir($tempPath)) {
            mkdir($tempPath, 0777, true);
        }

        // NEW CODE ADDITION: Sub-directories banana zaroori hai!
        $dataPath = $tempPath . '/data';
        $mediaPath = $tempPath . '/media';

        // Create the 'data' sub-directory (Jahaan pages.json file jaayegi)
        if (!is_dir($dataPath)) {
            mkdir($dataPath, 0777, true);
        }

        // Create the 'media' sub-directory (Agar media handling 'files' ho toh)
        if ($mediaHandling === 'files' && !is_dir($mediaPath)) {
            mkdir($mediaPath, 0777, true);
        }

        try {
            // --- Export Table Data ---
            foreach ($finalTableList as $tableName) {
                // Agar table 'pages' hai, toh hum dependency tree build karenge
                // Baaki tables ko skip kar sakte hain kyunki wo pages ke andar aa jayengi
                if ($tableName !== 'pages') {
                    // Agar aap chahte hain ke dependent tables alag se bhi export hon, toh isse rehne dein
                    // Warna 'continue;' use karein agar sirf pages.json hi chahiye.
                }

                $records = [];
                DB::table($tableName)->orderBy('id')->chunk(100, function ($rows) use (&$records, $tableName) {
                    foreach ($rows as $row) {
                        $rowArray = (array)$row;

                        // Check if this table has dependencies defined
                        if ($tableName === 'pages') {
                            // Fetch Sections for this Page
                            $rowArray['page_sections'] = DB::table('page_sections')
                                ->where('page_id', $row->id)
                                ->get()
                                ->map(function ($section) {
                                    $sectionArray = (array)$section;

                                    // Fetch Fields for this Section
                                    $sectionArray['page_section_fields'] = DB::table('page_section_fields')
                                        ->where('page_section_id', $section->id)
                                        ->get()
                                        ->map(function ($field) use ($section) {
                                            $fieldArray = (array)$field;

                                            if (!$section->is_listable) {
                                                // Fetch Field Data
                                                $fieldArray['field_data'] = DB::table('field_data')
                                                    ->where('page_section_field_id', $field->id)
                                                    ->get()
                                                    ->toArray();
                                            }

                                            return $fieldArray;

                                        })->toArray();

                                    // Fetch Items for this Section
                                    /*$fildDate = PageSection::where('id', $section->id)->first();
                                    $items = PageSectionItem::with('fieldData')->where('page_section_id', $fildDate->id)->get();
                                    dd($items);*/

                                    $sectionArray['page_section_items'] = DB::table('page_section_items')
                                        ->where('page_section_id', $section->id)
                                        ->get()

                                        ->map(function ($item) {
                                            $itemArray = (array)$item;

                                            // Fetch Field Data for Items
                                            $itemArray['field_data'] = DB::table('field_data')
                                                ->where('item_id', $item->id)
                                                ->get()
                                                ->toArray();

                                            return $itemArray;
                                        })->toArray();

                                    return $sectionArray;
                                })->toArray();
                        }

                        $records[] = $rowArray;
                    }
                });

                $jsonFormat = [
                    'table_name' => $tableName,
                    'records' => $records,
                    'records_exported' => count($records),
                ];

                file_put_contents("{$dataPath}/{$tableName}.json", json_encode($jsonFormat, JSON_PRETTY_PRINT));
            }

            // --- Handle Media ---
            /*if ($mediaHandling === 'files') {
                $mediaRecords = DB::table('media')
                    ->whereIn('model_type', $this->getModelMappings($finalTableList))
                    ->get();

                foreach ($mediaRecords as $media) {
                    $sourceSubPath = "{$media->id}/{$media->file_name}";
                    $sourceAbsolutePath = storage_path("app/public/{$sourceSubPath}");

                    if (File::exists($sourceAbsolutePath)) {
                        $destPath = "{$mediaPath}/{$media->id}";
                        if (!is_dir($destPath)) {
                            mkdir($destPath, 0777, true);
                        }

                        File::copy($sourceAbsolutePath, "{$destPath}/{$media->file_name}");
                    }
                }
                //file_put_contents("{$tempPath}/media/README.txt", 'Media files directory.');
            }*/

            // --- Archiving and Private Storage ---
            $fileName = 'export_' . now()->format('Ymd_His') . '_' . uniqid() . '.zip';
            // Final path for the zip file (storage/app/private/exports)
            $zipFilePath = storage_path('app/private/exports/' . $fileName);
            $filePathForDB = 'exports/' . $fileName; // Path for database record

            // Check and create the exports directory if it doesn't exist
            if (!is_dir(storage_path('app/private/exports'))) {
                mkdir(storage_path('app/private/exports'), 0755, true);
            }

            // Create the ZIP Archive
            $zip = new ZipArchive();
            if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
                throw new \Exception('Could not create ZIP archive at: ' . $zipFilePath);
            }

            // Add files from the temporary directory to the zip archive
            $files = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($tempPath),
                \RecursiveIteratorIterator::LEAVES_ONLY
            );
            foreach ($files as $name => $file) {
                // Skip directories (unless it's the root temp path)
                if (!$file->isDir()) {
                    $relativePath = substr($file->getPathname(), strlen($tempPath) + 1);
                    $zip->addFile($file->getPathname(), $relativePath);
                }
            }
            $zip->close();

            // --- Log Creation ---
            $log = ExportLog::create([
                'user_id' => Auth::id(),
                'exported_at' => now(),
                'selected_tables' => json_encode($finalTableList),
                'media_handling' => $mediaHandling,
                'backup_file_path' => $filePathForDB,
                'is_backup_available' => true,
                'notes' => $request->notes
            ]);

            // --- Cleanup ---
            $this->cleanupTempDirectory($tempPath);

            // --- Response ---
            return redirect()->route('admin.export.logs.index')
                ->with('success', 'Export process completed successfully. Log ID #' . $log->id . ' created.')
                ->with('download_url', route('admin.export.logs.download', $log->id));

        } catch (\Exception $e) {
            // Cleanup temp folder if export failed
            $this->cleanupTempDirectory($tempPath);

            // Check if a partially created zip file exists and try to delete it
            if (isset($zipFilePath) && file_exists($zipFilePath)) {
                File::delete($zipFilePath);
            }

            return redirect()->back()->with('error', 'Export failed: ' . $e->getMessage())->withInput();
        }
    }

    private function getModelMappings($tables)
    {
        // Aapki tables aur unke Models ka mapping
        $map = [
            'pages' => 'App\Models\Page',
            'posts' => 'App\Models\Post',
            'users' => 'App\Models\User',
            // Baaki models yahan add karein
        ];

        return array_intersect_key($map, array_flip($tables));
    }

    /**
     * Serves the saved backup file for download.
     * Mapped to: GET /admin/export/logs/{log}
     */
    public function download(ExportLog $log)
    {
        if (!$log->is_backup_available || !$log->backup_file_path) {
            return redirect()->route('admin.export.logs.index')
                ->with('error', 'Error: The requested backup file is not available or has been deleted.');
        }

        $relativePath = $log->backup_file_path;
        $absolutePath = storage_path($relativePath);

        // Check if the file exists on the server
        if (!file_exists(Storage::path($relativePath))) {
            return redirect()->route('admin.export.logs.index')
                ->with('error', 'Error: Backup file was found in the database but is missing from the server storage.');
        }

        try {
            $fileName = basename($absolutePath);

            return Storage::download($relativePath, $fileName);

        } catch (\Exception $e) {
            return redirect()->route('admin.export.logs.index')
                ->with('error', 'An error occurred during file download: ' . $e->getMessage());
        }
    }

    /**
     * Re-runs a fresh export using the parameters stored in a previous log entry.
     * Mapped to: POST /admin/export/logs/{log}/re-export
     */
    public function reExport(ExportLog $log)
    {
        // 1. Fetch old parameters from the log entry
        // Purane log se selected tables aur media handling choice nikal rahe hain
        $oldSelectedTables = json_decode($log->selected_tables, true);
        $oldMediaHandling = $log->media_handling;

        if (empty($oldSelectedTables)) {
            return redirect()->route('admin.export.logs.index')
                ->with('error', 'Re-Export failed: No tables were recorded in the original log entry.');
        }

        $finalTableList = array_unique($oldSelectedTables);
        $mediaHandling = $oldMediaHandling;

        $tempDirName = 're_export_temp_' . time();
        $tempPath = storage_path('app/temp/' . $tempDirName);
        if (!is_dir($tempPath)) {
            mkdir($tempPath, 0777, true);
        }

        try {
            // $exportService->exportTables($finalTableList, $tempPath);
            file_put_contents($tempPath . '/table_data.json', json_encode(['re_export_tables' => $finalTableList, 'source_log_id' => $log->id]));

            if ($mediaHandling === 'files') {
                // $exportService->copyMediaFiles($tempPath);
                file_put_contents($tempPath . '/media_info.txt', 'Media files included for Re-Export.');
            }

            $fileName = 're_export_' . now()->format('Ymd_His') . '_from_log_' . $log->id . '.zip';
            $storagePath = 'private/';
            $filePath = $storagePath . $fileName;
            $zipFilePath = storage_path('app/' . $filePath);

            $zip = new ZipArchive();
            if ($zip->open($zipFilePath, ZipArchive::CREATE) !== TRUE) {
                throw new \Exception('Could not create the ZIP archive.');
            }

            $files = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($tempPath),
                \RecursiveIteratorIterator::LEAVES_ONLY
            );
            foreach ($files as $name => $file) {
                if (!$file->isDir()) {
                    $relativePath = substr($file, strlen($tempPath) + 1);
                    $zip->addFile($file, $relativePath);
                }
            }
            $zip->close();

            $newLog = ExportLog::create([
                'user_id' => Auth::id(),
                'exported_at' => now(),
                'selected_tables' => json_encode($finalTableList),
                'media_handling' => $mediaHandling,
                'backup_file_path' => $filePath,
                'is_backup_available' => true,
                'notes' => 'Re-Export from Log ID: ' . $log->id,
            ]);

            $this->cleanupTempDirectory($tempPath);

            return redirect()->route('admin.export.logs.index')
                ->with('success', 'Re-Export based on Log ID #' . $log->id . ' completed successfully. New Log ID #' . $newLog->id . ' created.')
                ->with('download_url', route('admin.export.logs.download', $newLog->id));

        } catch (\Exception $e) {
            // Cleanup temp folder if export failed
            $this->cleanupTempDirectory($tempPath);
            return redirect()->route('admin.export.logs.index')
                ->with('error', 'Re-Export failed: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified export log and its associated backup file permanently.
     * Mapped to: DELETE /admin/export/logs/{log}
     */
    public function destroy(Request $request, ExportLog $log)
    {
        $logId = $log->id;
        $permanentDelete = $request->permanent_delete ?? false;
        $filePath = $log->backup_file_path;

        if ($filePath && $log->is_backup_available) {
            try {
                if (Storage::exists($filePath)) {
                    Storage::delete($filePath);
                }

                $log->update([
                    'is_backup_available' => false,
                    'backup_file_path' => null,
                ]);

            } catch (\Exception $e) {
                return redirect()->route('admin.export.logs.index')
                    ->with('error', 'Error: Backup file could not be deleted from the server storage: ' . $e->getMessage());
            }
        }

        if ($permanentDelete) {
            try {
                $log->delete();
            } catch (\Exception $e) {
                return redirect()->route('admin.export.logs.index')
                    ->with('error', 'Error: Export log #' . $logId . ' could not be deleted from the database: ' . $e->getMessage());
            }
        }

        return redirect()->route('admin.export.logs.index')
            ->with('success', 'Export log #' . $logId . ' and its associated backup file have been permanently deleted (non-recoverable).');
    }

    /**
     * Display the view for creating an import log in the administration section.
     */
    public function createImport()
    {
        return view('admin.export.logs.create_import');
    }

    /**
     * Handles the import process for a backup file uploaded by the user.
     *
     * This method processes the backup file by validating the input,
     * uploading the ZIP file to a private temporary folder, extracting its contents,
     * and performing initial validation checks. If successful, it redirects the user
     * to the next step in the import process while storing the temporary folder path in the session.
     *
     * @param \Illuminate\Http\Request $request The HTTP request instance containing the backup file and options.
     * @return \Illuminate\Http\RedirectResponse Redirects to the appropriate page with success or error messages.
     * @throws \Exception If the ZIP file cannot be opened, or the required structure/file is missing.
     */
    public function storeImport(Request $request)
    {
        $request->validate([
            'backup_file' => 'required|file|mimes:zip|max:102400',
            'overwrite_media' => 'nullable|boolean',
        ]);

        $file = $request->file('backup_file');
        $tempDirName = 'import_temp_' . time() . '_' . uniqid();

        $baseTempPath = storage_path('app/private/temp');
        $specificTempPath = $baseTempPath . '/' . $tempDirName;
        $diskPathForDB = 'temp/' . $tempDirName;

        try {
            if (!File::isDirectory($specificTempPath)) {
                File::makeDirectory($specificTempPath, 0775, true);
            }

            $fileName = $file->getClientOriginalName();

            $file->move($specificTempPath, $fileName);

            $zipFilePath = $specificTempPath . '/' . $fileName;

            if (!File::exists($zipFilePath)) {
                throw new \Exception("File upload failed to move to: " . $zipFilePath);
            }

            $zip = new ZipArchive();
            if ($zip->open($zipFilePath) !== TRUE) {
                throw new \Exception('Could not open the uploaded ZIP file.');
            }

            $zip->extractTo($specificTempPath);
            $zip->close();

            if (!File::isDirectory($specificTempPath . '/data')) {
                throw new \Exception('The backup file is missing the mandatory "data" directory.');
            }

            $importLog = ImportLog::create([
                'user_id' => Auth::id(),
                'status' => 'PENDING_PREVIEW',
                'temp_file_path' => $diskPathForDB,
                'uploaded_at' => now(),
                'overwrite_media' => $request->boolean('overwrite_media'),
                'note' => $request->input('note'),
            ]);

            File::delete($zipFilePath);

            return redirect()->route('admin.export.logs.import.preview', $importLog->id)
                ->with('success', 'File uploaded and extracted. Review the tables before restoration.');

        } catch (\Exception $e) {
            if (File::isDirectory($specificTempPath)) {
                File::deleteDirectory($specificTempPath);
            }

            return redirect()->back()
                ->with('error', 'Import failed: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Handles the preview process for an import log.
     *
     * This method validates the status of the provided import log to ensure
     * it is eligible for preview, processes the temporary files to extract
     * and count the records in the import data, and prepares a preview
     * for the admin to review the data before starting or continuing
     * the import process.
     *
     * @param ImportLog $importLog The import log instance being previewed.
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\View\View
     */
    public function preview(ImportLog $importLog)
    {
        // Path jahan humne file extract ki thi
        $tempPath = storage_path('app/private/' . $importLog->temp_file_path);
        $dataPath = $tempPath . '/data';

        if (!File::isDirectory($dataPath)) {
            return redirect()->back()
                ->with('error', 'Extracted data directory not found.');
        }

        $tableFiles = [];
        $totalRecords = 0;

        // Scan all JSON files in the /data directory
        $files = File::files($dataPath);
        foreach ($files as $file) {
            $fileName = $file->getFilename();
            $tableName = str_replace('.json', '', $fileName);

            // Count records in JSON
            $content = json_decode(File::get($file->getPathname()), true);
            $count = is_array($content) ? count($content) : 0;

            $tableFiles[] = [
                'table' => $tableName,
                'count' => $count,
                'file' => $fileName
            ];
            $totalRecords += $count;
        }

        return view('admin.export.logs.import_preview', compact('importLog', 'tableFiles', 'totalRecords'));
    }

    /**
     * Confirms the initiation of the import process for the given import log.
     *
     * This method checks the status of the provided ImportLog to verify if
     * the import process can begin. If eligible, a background job is
     * dispatched to handle the import, the import log status is updated,
     * and a success message is returned. Otherwise, an error message is
     * returned if the process has already started or completed.
     *
     * @param ImportLog $importLog The import log instance to be processed.
     * @return \Illuminate\Http\RedirectResponse The response to redirect the user with a status message.
     */
    public function confirmImport(ImportLog $importLog)
    {
//        if ($importLog->status !== 'PENDING_PREVIEW') {
//            return redirect()->route('admin.export.logs.import.index')->with('error', 'Import process already started or finished.');
//        }

        $this->importLogsData($importLog);
//        BackupImportProcessJob::dispatch($importLog);

        $importLog->update(['status' => 'QUEUED']);

        return redirect()->route('admin.export.logs.import.index')
            ->with('success', "Import process started successfully in the background (Log ID: {$importLog->id}). Check the Import Logs for status updates.");
    }

    public function importLogsData(ImportLog $importLog)
    {
        //$importLog = $this->importLog;
        $importLog->update(['status' => 'PROCESSING']);
        $tempPath = storage_path('app/private/' . $importLog->temp_file_path);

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

    /**
     * Displays the imported logs index view with paginated import logs data.
     */
    public function importLogsIndex()
    {
        $importLogs = ImportLog::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.export.logs.import_index', compact('importLogs'));
    }

    public function retryImport(ImportLog $importLog)
    {
        if (!$importLog->canBeRetried()) {
            return back()->with('error', 'Cannot retry: Temporary files are missing or job is not in failed status.');
        }

        $importLog->update([
            'status' => 'QUEUED',
            'error_message' => null
        ]);

        BackupImportProcessJob::dispatch($importLog);

        return back()->with('success', 'Import job has been re-queued.');
    }
}
