<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    protected $table = 'templates';
    protected $primaryKey = 'id';

    protected $fillable = [
        'event_id',
        'template_name',
        'template_image',
        'source_code'
    ];

    // Relationship
    public function event(){
        return $this->belongsTo(Event::class, 'event_id', 'event_id');
    }

}