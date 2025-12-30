<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    /** @use HasFactory<\Database\Factories\PostFactory> */
    use HasFactory;

    protected $table = 'posts';

    protected $fillable = ['title', 'body'];

    public function tags()
    {
        return $this->belongsToMany(Tag::class, foreignPivotKey: 'post_id');
    }
}

// php artisan tinker
// $tag = App\Models\Tag::find(1);
// $tag->jobs()->attach(7); // attach job listing id 7 to tag id 1