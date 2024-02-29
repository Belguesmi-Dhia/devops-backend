<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sheet extends Model
{
    use HasFactory;
    protected $table = 'sheets';

    protected $fillable = [
        'title','description','file','free','price','paying',
        'status','chapter_id','subject_id','diploma_id'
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
    public function prices()
    {
        return $this->hasMany(Price::class);
    }
    public function users()
    {
        return $this->belongsToMany(User::class);
    }
}
