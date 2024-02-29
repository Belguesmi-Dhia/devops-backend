<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Answerqcm extends Model
{
    use HasFactory;
    protected $table = 'answer_qcm';

    protected $fillable = [
        'answer','correct','qcm_id','position'
    ];
    public function qcm()
    {
        return $this->belongsTo(Qcm::class);
    }
}
