<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'publisher',
        'publication_year',
        'isbn',
        'pages',
        'language',
        'description',
        'cover_image',
        'stock',
        'available_stock',
        'category_id'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }



    public function isAvailable()
    {
        return $this->available_stock > 0;
    }
}
