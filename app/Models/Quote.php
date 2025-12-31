<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Quote extends Model
{
    protected $guarded=[];
    
    public function customerquotedetail()
    {
       return $this->belongsTo(QuotationCustomerDetail::class, 'customerquotedetail_id', 'id');
    }
    
     public function quoteamount()
    {
       return $this->belongsTo(QuoteAmount::class, 'customerquotedetail_id', 'id');
    }
    
    public function glasstype()
    {
       return $this->belongsTo(GlassType::class, 'glass_A', 'id');
    }
    
    
    public function seprator()
    {
       return $this->belongsTo(SpacerCategory::class, 'separator', 'id');
    }
    
    public function termination()
    {
       return $this->belongsTo(Termination::class, 'termination', 'id');
    }
    
    public function customer()
    {
       return $this->belongsTo(User::class, 'customer_id', 'id');
    }
    
    
    public function elemente()
    {
       return $this->belongsTo(Category::class, 'element', 'id');
    }
    
    public function shapecut()
    {
        return $this->belongsTo(Pieced::class, 'pieced', 'id');
    }
    
   
    public function circularcutdetail()
    {
        return $this->belongsTo(Cuts::class,'circularcut','id');
    }
   
    
   
    
}
