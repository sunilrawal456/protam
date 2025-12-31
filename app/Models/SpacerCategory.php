<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class SpacerCategory extends Model
{
    protected $guarded=[];
    
     public function spacerdetails()
    {
        return $this->hasMany(Spacer::class);
    }
}
