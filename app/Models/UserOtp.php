<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserOtp extends Model
{
    protected $fillable = ['user_id', 'otp', 'expires_at', 'is_verified'];

    public function user()
    {
        return $this->belongsTo(Usermodel::class, 'user_id');
    }
}
