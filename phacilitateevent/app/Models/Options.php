<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Options extends Model
{
    use HasFactory;

    protected $fillable = [
        'question_id',
        'option',
        'answer',
    ];

    // Options belongs to one question
    public function question()
    {
        return $this->belongsTo(Questions::class, 'question_id', 'id');
    }
}