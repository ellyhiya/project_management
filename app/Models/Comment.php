<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    // Add this line:
    protected $fillable = ['content', 'user_id', 'project_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
