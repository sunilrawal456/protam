<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Pieced extends Model
{
    protected $guarded=[];
    
    public function pieceTypeDetails()
    {
        return $this->hasMany(PiecedTypeDetails::class,'pieced_id','id');
    }
}
