<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FlashcardUser extends Model
{
    use HasFactory;
    protected $table = 'flashcard_user';

    protected $fillable = [
        'flashcard_id',
        'user_id',
        'difficult'
    ];
}
