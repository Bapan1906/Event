<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'roles';
    protected $primaryKey = 'id';
    protected $fillable = ['title', 'event_id']; 
    use HasFactory;

    public function users()
    {
        return $this->hasMany(User::class);
    }

    // add new
    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id', 'event_id');
    }

}
