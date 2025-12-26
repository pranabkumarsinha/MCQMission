<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceVerify extends Model
{
    use HasFactory;

    public $table = "attendance_verify";

    /**
     * Write code on Method
     *
     * @return response()
     */
    protected $fillable = [
        'student_id',
        'token',
    ];

    /**
     * Write code on Method
     *
     * @return response()
     */
    public function attendance()
    {
        return $this->belongsTo(Attendance::class, 'student_id', 'id');
    }
}
