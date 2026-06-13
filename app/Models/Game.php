<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $fillable = ['name', 'slug', 'cover_image', 'genre', 'developer', 'publisher'];

    public function articles() { return $this->hasMany(Article::class); }
}