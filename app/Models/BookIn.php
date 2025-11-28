<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookIn extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'sender',
        'letter_number',
        'subject',
        'letter_date',
        'letter_file',
        'receipt_date',
        'notes'
    ];
    
    protected $dates = [
        'letter_date',
        'receipt_date'
    ];
}
