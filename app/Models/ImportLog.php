<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImportLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'status',
        'temp_file_path',
        'uploaded_at',
        'completed_at',
        'overwrite_media',
        'error_message',
        'note',
    ];

    protected $casts = [
        'uploaded_at' => 'datetime',
        'completed_at' => 'datetime',
        'overwrite_media' => 'boolean',
        'extras' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function canBeRetried()
    {
        return $this->status === 'FAILED' &&
            \File::isDirectory(storage_path('app/' . $this->temp_file_path));
    }

}
