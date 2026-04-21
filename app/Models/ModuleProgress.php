<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModuleProgress extends Model
{
    protected $fillable = ['user_id', 'module', 'progress'];
    protected $table = 'module_progresses';

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}


