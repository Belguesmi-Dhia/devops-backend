<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OfficialDate extends Model
{
    use HasFactory;
    protected $table = 'official_dates';

    protected $fillable = [
        'number','title','date','start_hour','end_hour'
    ];
}
