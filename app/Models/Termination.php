<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Termination extends Model
{
    protected $guarded=[];
    public function terminationdetails()
    {
        return $this->hasMany(TerminationDetail::class);
    }
}
