<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Upload extends Model
{
    use HasFactory;

    protected $fillable = [
        'subject_code',
        'subject_name',
        'upload_file_name',
    ];

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_code', 'id');
    }
}
