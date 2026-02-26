<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Upload extends Model
{
    // These are the only columns we allow to be filled via the form
    protected $fillable = ['uuid', 'task_uuid', 'title', 'path', 'expires_at', 'is_blocked', 'report_count'];

    // This tells Laravel to treat the expiration as a real date/time object
    protected $casts = [
        'expires_at' => 'datetime',
    ];
}