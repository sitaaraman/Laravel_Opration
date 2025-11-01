<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    protected $table = 'postcomments';

    protected $fillable = [
        'post_id',
        'commentator_name',
        'comment',
    ];
    
    public function posts(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }
}
