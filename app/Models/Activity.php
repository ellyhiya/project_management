<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    // Add 'type' here
    protected $fillable = ['description', 'user_id', 'project_id', 'type'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
