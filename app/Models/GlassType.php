<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class GlassType extends Model
{
    protected $guarded = [];
    
    public function glassTypeDetails()
    {
        return $this->hasMany(GlassTypeDetails::class);
    }
    
    
   
}
