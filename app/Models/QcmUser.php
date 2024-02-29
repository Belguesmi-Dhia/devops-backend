<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QcmUser extends Model
{
    use HasFactory;
    protected $table = 'qcm_user';

    protected $fillable = [
        'qcm_id',
        'user_id',
        'correct'
    ];
}
