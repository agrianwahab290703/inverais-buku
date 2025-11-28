<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookOut extends Model
{
    use HasFactory;

    protected $fillable = [
        'letter_number',
        'letter_date',
        'subject',
        'destination'
    ];

    protected $dates = [
        'letter_date'
    ];

    public function items()
    {
        return $this->hasMany(BookOutItem::class);
    }
}
