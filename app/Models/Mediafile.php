<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mediafile extends Model
{
    use HasFactory;
    protected $table = 'mediafiles';

    public function media()
    {
        return $this->belongsTo(Media::class);
    }
}
