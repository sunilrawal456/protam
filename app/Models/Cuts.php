<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Cuts extends Model
{
   protected $guarded=[];
   
    public function cutsdetails()
    {
        return $this->hasMany(CutsDetail::class);
    }
}
