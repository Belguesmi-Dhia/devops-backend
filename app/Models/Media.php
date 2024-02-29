<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    use HasFactory;
    protected $table = 'medias';

    protected $fillable = [
        'file',
        'type',
        'like',
        'user_id',
        'group_id'
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function group()
    {
        return $this->belongsTo(Group::class);
    }
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }
    public function likes()
    {
        return $this->hasMany(Like::class);
    }
    public function mediafiles()
    {
        return $this->hasMany(Mediafile::class);
    }
}
