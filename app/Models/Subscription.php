<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;
    protected $table = 'subscriptions';

    protected $fillable = [
        'start_date','end_date','diploma_id','payment_token','user_id'
    ];
    public function diploma()
    {
        return $this->belongsTo(Diploma::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
