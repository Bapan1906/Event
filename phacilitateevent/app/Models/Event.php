<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $table = 'events';
    protected $primaryKey = 'event_id';

    protected $fillable = [
        'event_name',
        'event_details',
        'event_image',
        'event_status',
    ];

    // Relationship: An event has many roles 
    // add new
    public function roles()
    {
        return $this->hasMany(Role::class, 'event_id', 'event_id');
    }
}