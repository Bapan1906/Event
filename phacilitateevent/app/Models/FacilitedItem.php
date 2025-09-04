<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FacilitedItem extends Model
{
    use HasFactory;
    protected $table = 'facilitated_items';
    protected $fillable = ['category_id', 'role_id', 'facilited_items', 'event_id'];
    protected $primaryKey = 'facilited_id';



    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

   
    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id', 'event_id'); 
    }

    
}
