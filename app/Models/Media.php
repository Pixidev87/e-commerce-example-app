<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    use HasFactory;

    protected $fillable = [
        'original_file_name',
        'custom_file_name',
        'file_path',
        'original_file_extension',
        'file_extension',
        'file_size',
        'mime_type',
    ];
}
