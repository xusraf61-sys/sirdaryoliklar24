<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'title_uz',
        'title_ru',
        'slug',
        'body_uz',
        'body_ru',
        'category_id',
        'image',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'special',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }
}
