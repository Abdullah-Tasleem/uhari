<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Blog extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'short_description',
        'content',
        'featured_image',
        'blog_category_id',
        'status',
        'type',
        'meta_description',
    ];

    public function category()
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    public function tags()
    {
        return $this->belongsToMany(BlogTag::class, 'blog_blog_tag', 'blog_id', 'blog_tag_id');
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
