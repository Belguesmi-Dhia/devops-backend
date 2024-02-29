<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Examen extends Model
{
    use HasFactory;
    protected $table = 'examens';

    protected $fillable = [
        'name',
        'user_id',
        'time',
    ];

    public function examen_questions()
    {
        return $this->hasMany(ExamenQuestion::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
