<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    use HasFactory;
    protected $table = 'groups';

    protected $fillable = [
        'name',
        'description',
        'status'
    ];
    public function users()
    {
        return $this->belongsToMany(User::class)->withPivot('status','is_mute', 'last_seen');
    }
    public function creator()
    {
        return $this->belongsTo(User::class);
    }
    public function setStatusForUser(User $user, $status)
    {
        $this->users()->updateExistingPivot($user->id, ['status' => $status]);
    }
    public function medias()
    {
        return $this->hasMany(Media::class);
    }
    public function messages()
    {
        return $this->hasMany(Message::class);
    }
    public function diploma()
    {
        return $this->belongsTo(Diploma::class);
    }
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}
