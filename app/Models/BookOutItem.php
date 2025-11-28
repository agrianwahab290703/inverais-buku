<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookOutItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_out_id',
        'book_title',
        'quantity'
    ];

    public function bookOut()
    {
        return $this->belongsTo(BookOut::class);
    }
}
