<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chapter extends Model
{
    use HasFactory;
    protected $table = 'chapters';

    protected $fillable = [
        'name','description','subject_id'
    ];
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
    public function qcms()
    {
        return $this->hasMany(Qcm::class);
    }
    public function flash_cards()
    {
        return $this->hasMany(Flashcard::class);
    }
}
