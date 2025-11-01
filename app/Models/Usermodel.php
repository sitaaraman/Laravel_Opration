<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Usermodel extends Authenticatable
{
    
    protected $table = 'users_data_table';
    protected $fillable = [
    
        'username',
        'email',
        'gender',
        'dateofbirth',
        'profile_photo_path',
        'phone_number',
        'hobbies',
        'courses',
        'password',
        'slug',
    ];
}
