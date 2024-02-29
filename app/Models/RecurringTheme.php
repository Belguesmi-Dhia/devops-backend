<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecurringTheme extends Model
{
    use HasFactory;
    protected $table = 'recurring_themes';

    protected $fillable = [
        'chapter_id','title','percent'
    ];
    public function chapter()
    {
        return $this->belongsTo(Chapter::class);
    }
}
