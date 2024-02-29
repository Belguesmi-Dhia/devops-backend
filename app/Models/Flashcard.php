<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Flashcard extends Model
{
    use HasFactory;
    protected $table = 'flash_cards';

    protected $fillable = [
        'question','position','answer','correct','chapter_id',
           'score','time','category',
        'level','image','status','subject_id','diploma_id','pay','title'
    ];
    public function chapter()
    {
        return $this->belongsTo(Chapter::class);
    }
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
    public function diploma()
    {
        return $this->belongsTo(Diploma::class);
    }
    public function users()
    {
        return $this->belongsToMany(User::class)->withPivot('difficult');
    }
}
