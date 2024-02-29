<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionStripe extends Model
{
    use HasFactory;
    protected $table = 'subscription_stripe';

    protected $fillable = [
        'name','description','monthly_amount','yearly_amount','duration','price_id','percentage'
    ];
}
