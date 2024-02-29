<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamenQuestion extends Model
{
    use HasFactory;
    protected $table = 'examen_questions';

    protected $fillable = [
        'examen_id',
        'question',
        'answer',
        'correct_answer',
        'position'
    ];
    public function examen()
    {
        return $this->belongsTo(Examen::class);
    }
}
