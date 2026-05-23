<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogCategory extends Model
{
    protected $fillable = [
        'name',
        'parent_id',
    ];

    public function parent()
    {
        return $this->belongsTo(BlogCategory::class, 'parent_id');
    }
    public function blogs()
    {
        return $this->hasMany(Blog::class);
    }
    public function children()
    {
        return $this->hasMany(BlogCategory::class, 'parent_id');
    }
}
