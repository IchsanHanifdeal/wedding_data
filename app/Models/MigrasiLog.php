<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MigrasiLog extends Model
{
    protected $table = 'migrasi_logs';

    protected $fillable = [
        'file_name',
        'success_count',
        'fail_count',
        'duplicate_count',
        'created_by',
    ];

    public function uploader()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
