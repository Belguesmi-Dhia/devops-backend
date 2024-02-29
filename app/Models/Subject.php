<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;
    protected $table = 'subjects';

    protected $fillable = [
        'name','description','diploma_id'
    ];
    public function diploma()
    {
        return $this->belongsTo(Diploma::class);
    }
    public function chapters()
    {
        return $this->hasMany(Chapter::class);
    }
    public function qcms()
    {
        return $this->hasMany(Qcm::class);
    }
    public function flashcards()
    {
        return $this->hasMany(Flashcard::class);
    }
    public function groups()
    {
        return $this->hasMany(Group::class);
    }
}
