<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionsSets extends Model
{
    use HasFactory;

    protected $table = 'questions_sets';

    protected $fillable = [
        'question_set_name',
        'event_id',
        'status',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }
}
