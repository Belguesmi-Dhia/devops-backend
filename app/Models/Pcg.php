<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pcg extends Model
{
    use HasFactory;
    protected $table = 'pcgs';

    protected $fillable = [
        'classe','title'
    ];
}
