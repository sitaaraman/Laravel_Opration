<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Member extends Model
{
    protected $fillable =[
        'membername',
        'email',
    ];

    public function phone():HasOne{
        return $this->hasOne(Phone::class);
    }
}
