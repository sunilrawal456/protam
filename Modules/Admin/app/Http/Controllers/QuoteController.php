<?php
namespace Modules\Admin\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{Quote,Category,Product,Thickness};

class QuoteController extends Controller
{
    public function index()
    {
       $quotes=Quote::OrderBy('id','desc')->get();
       $categories=Category::OrderBy('name','asc')->get();
       return view('admin::quote.index',compact('quotes','categories')) ;
    }
    
    public function get_products(Request $request)
    {
        $category_id = $request->category_id;
        $products = Product::where('category_id', $category_id)->get();
    
        $output = '';
        foreach ($products as $product) {
            $output .= '<option value="' . $product->id . '">' . $product->name . '</option>';
        }
    
        return response()->json(['options' => $output]);
        
    }
    
   public function get_thicknesses(Request $request)
   {
        $product_id = $request->product_id;
        $thicknesses = Thickness::where('product_id', $product_id)->get();
    
        $output = '';
        foreach ($thicknesses as $thickness) {
            $output .= '<option value="' . $thickness->id . '">' . $thickness->thickness . '</option>';
        }
    
        return response()->json(['options' => $output]);
       
   } 
   
   
   public function getprotamprice(Request $request)
   {
        $thickness = Thickness::find($request->thickness_id);
        if ($thickness) {
            return response()->json([
                'protam_price' => $thickness->protam_price
            ]);
        }
    
        return response()->json([
            'protam_price' => '<span style="color: red;">UPON REQUEST</span>'
        ]);
   }
   
   public function calculatedimensions(Request $request)
   {
        $width = (float) $request->width;
        $height = (float) $request->height;
        $width_m = $width / 1000;
        $height_m = $height / 1000;

        $area = round($width_m * $height_m, 2);
        $perimeter = round(2 * ($width_m + $height_m), 2);

        return response()->json([
            'area' => $area*1000,
            'perimeter' => $perimeter*1000
        ]);
       
   }
   
   
   
    
}