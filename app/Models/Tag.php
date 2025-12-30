<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    /** @use HasFactory<\Database\Factories\TagFactory> */
    use HasFactory;

    public function jobs()
    {
        return $this->belongsToMany(Job::class, relatedPivotKey: 'job_listing_id');
    }

     public function posts()
    {
        return $this->belongsToMany(Post::class, relatedPivotKey: 'post_id');
    }
}

// Add job to tag relationship
// php artisan tinker
// $tag = App\Models\Tag::find(1);
// $tag->jobs()->attach(7); // attach job listing id 7 to tag id 1