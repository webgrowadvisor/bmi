<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'short_description',
        'content',
        'thumbnail',
        'status',
        'meta_title',
        'meta_desc',
        'offer_date',
        'price',
        'meta_keywords',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

}
