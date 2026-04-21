<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Book extends Model
{
   
    protected static function boot()
{
    parent::boot();

    static::creating(function ($book) {
        $book->slug = Str::slug($book->title);
    });
}

}

