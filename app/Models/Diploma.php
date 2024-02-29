<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Diploma extends Model
{
    use HasFactory;
    protected $table = 'diplomas';

    protected $fillable = [
        'name'
    ];
    public function subjects()
    {
        return $this->hasMany(Subject::class);
    }
    public function qcms()
    {
        return $this->hasMany(Qcm::class);
    }
    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }
    public function groups()
    {
        return $this->hasMany(Group::class);
    }
}
