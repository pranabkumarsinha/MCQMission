<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserMaster extends Model
{
    use HasFactory;

    public $table = "users_master";

    protected $fillable = [
        'user_name',
        'email',
    ];
}
