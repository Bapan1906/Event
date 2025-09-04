<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;
    protected $fillable = [
        'agent_id',
        'land_id',
        'link',
        'is_read',
    ];

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }
    
}
