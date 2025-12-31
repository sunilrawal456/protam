<?php
namespace App\Http\Controllers\Web;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\{
        Category,
        GlassType,
        GlassTypeDetails,
        Termination,
        PiecedTypeDetails,
        Cuts,
        SpacerCategory,
        Color,
        Spacer,
        Pieced,
        QuoteAmount,
        Quote,
        QuotationCustomerDetail,
        TerminationDetail,
        CutsDetail
    };
use Barryvdh\DomPDF\Facade\Pdf;

class QuoteController extends Controller
{
    
    
    public function quotation()
    {
       $quotes = Quote::OrderBy('id','desc')->get();
       $categories = Category::where('name','vidrios')->get();
       $spacercategories=SpacerCategory::OrderBy('name','asc')->get();
       $colors = Color::OrderBy('name','asc')->get();
       return view('quotation.index',compact('quotes','categories','spacercategories','colors')) ;
    }
    
    public function index()
    {
       $quotes=Quote::OrderBy('id','desc')->get();
       $categories=Category::OrderBy('name','asc')->get();
       return view('admin::quote.index',compact('quotes','categories')) ;
    }
    
    public function get_products(Request $request)
    {
        $category_id = $request->category_id;
        $glasstypes = GlassType::get();
        $output = '';
        foreach ($glasstypes as $glasstype) {
            $output .= '<option value="' . $glasstype->id . '">' . $glasstype->name . '</option>';
        }
    
        return response()->json(['options' => $output]);
        
    }
    
    
    public function get_edit_products(Request $request)
    {
        $category_id = $request->category_id;
        $glasstypes = GlassType::get();
        $quote = Quote::where('id',$request->quotation_id)->first();
        $output = '';
        foreach ($glasstypes as $glasstype) {
            $selected = ($glasstype->id == $quote->glass_A) ? 'selected' : '';
            $output .= '<option value="' . $glasstype->id . '" ' . $selected . '>' . $glasstype->name . '</option>';
        }
        return response()->json(['options' => $output]);

    }
    
    
    public function get_thicknesses(Request $request)
    {
        
        $product_id = $request->product_id;
        $thicknesses = GlassTypeDetails::where('glass_type_id', $product_id)->get();
        $output = '';
        foreach ($thicknesses as $thickness) {
        $output .= '<option value="' . $thickness->thickness . '" data-glass-type-id="' . $thickness->glass_type_id . '">' . $thickness->thickness . '</option>';
        }
        
        return response()->json(['options' => $output]);

    } 
   
   
   public function get_edit_thickness(Request $request)
   {
       
        $product_id = $request->product_id;
        $thicknesses = GlassTypeDetails::where('glass_type_id', $product_id)->get();
        $quote = Quote::where('id',$request->quote_id)->first();
        $output = '';
        foreach ($thicknesses as $thickness) {
            $selected = ($thickness->thickness == $quote->glass_A_thickness) ? 'selected' : ''; 
            $output .= '<option value="' . $thickness->thickness . '" data-glass-type-id="' . $thickness->glass_type_id . '" ' . $selected . '>' 
                      . $thickness->thickness . 
                      '</option>';
        }

        
        return response()->json(['options' => $output]); 
       
   }
   
   
   
      public function get_thicknesses_B(Request $request)
      {
          
            $product_id = $request->product_id;
            $thicknesses = GlassTypeDetails::where('glass_type_id', $product_id)->get();
            $output = '';
            foreach ($thicknesses as $thickness) {
            $output .= '<option value="' . $thickness->thickness . '" data-glass-type-id="' . $thickness->glass_type_id . '">' . $thickness->thickness . '</option>';
            }
            
            return response()->json(['options' => $output]);
      }
  
  
  public function get_edit_thicknesses_B(Request $request)
  {
        $product_id = $request->product_id;
        $thicknesses = GlassTypeDetails::where('glass_type_id', $product_id)->get();
        $quote = Quote::where('id',$request->quote_id)->first();
        
        $output = '';
        foreach ($thicknesses as $thickness) {
            $selected = ($thickness->thickness == $quote->glass_B_thickness) ? 'selected' : ''; 
            $output .= '<option value="' . $thickness->thickness . '" data-glass-type-id="' . $thickness->glass_type_id . '" ' . $selected . '>' 
                      . $thickness->thickness . 
                      '</option>';
        }
        
        return response()->json(['options' => $output]);
      
      
  }
   
   
   
   public function getterminations()
   {
       $terminations = Termination::get();
         return response()->json([
            'terminations' => $terminations
        ]);
       
   }
   
   
   public function getdrillings()
   {
       $cuts = Cuts::get();
         return response()->json([
            'drillings' => $cuts
        ]);
   }
   
   
   public function getpieces()
   {
      $pieces= Pieced::get();
      return response()->json([
            'pieces' => $pieces
        ]);
   }
   
   
   public function get_edit_pieces(Request $request)
   {
        $pieces = Pieced::get();
        $quote = Quote::where('id',$request->quotation_id)->first();
     
        return response()->json([
            'pieces' => $pieces,
            'quotepiece' =>$quote->pieced
        ]);
   }
   
   
   public function getcircularcut()
   {
       $cuts= Cuts::get();
       return response()->json([
            'cuts' => $cuts
        ]);  
   }
   
   
   
   public function getprotamprice(Request $request)
   {
         
      $pricedata =GlassTypeDetails::where('glass_type_id',$request->glass_type_id)->where('thickness',$request->thickness)->first();
      return response()->json([
            'protam_price' => $pricedata->protam_price ?? 0,

        ]);
   }
   
   
   
   public function getprotamprice_B(Request $request)
   {
         
      $pricedata =GlassTypeDetails::where('glass_type_id',$request->glass_type_id)->where('thickness',$request->thickness)->first();
      return response()->json([
           'protam_price' => $pricedata->protam_price ?? 0,

        ]);
   }
   
   
   public function termination_thickness_protamprice(Request $request)
   {
      
     $pricedata =TerminationDetail::where('termination_id',$request->terminationId)->where('thickness',$request->thickness)->first();
      return response()->json([
           'protam_price' => $pricedata->protam_price ?? 0,

        ]);
   }
   
   
   public function get_shape_cut_protam_price(Request $request)
   {
         $pricedata =PiecedTypeDetails::where('pieced_id',$request->pieced_id)->where('thickness',$request->thickness)->first();
         return response()->json([
               'protam_price' => $pricedata->protam_price ?? 0,
            ]);
       
   }
   
   
   public function get_circular_cut_protam_price(Request $request)
   {
        $pricedata =CutsDetail::where('cuts_id',$request->pieced_id)->where('thickness',$request->thickness)->first();
        return response()->json([
           'protam_price' => $pricedata->protam_price ?? 0,

        ]);
   }
   
   
   
   
   
   public function thickness_separator_dropdown_price(Request $request)
   {
      
      $pricedata =Spacer::where('spacer_category_id',$request->spacercategoryId)->where('thickness',$request->thickness)->first();
      return response()->json([
            'protam_price' => $pricedata->protam_price
        ]);

        
   }
   
   
   public function get_terminationthickness(Request $request)
   {
       
        $product_id = $request->product_id;
        $terminations = TerminationDetail::where('termination_id', $product_id)->get();
        $output = '';
        foreach ($terminations as $termination) {
        $output .= '<option value="' . $termination->thickness . '" data-termination-type-id="' . $termination->termination_id . '">' . $termination->thickness . '</option>';
        }
        
        return response()->json(['options' => $output]);
   }
   
   
   
   public function edit_terminationthickness(Request $request)
   {
        $product_id = $request->product_id;
        $terminations = TerminationDetail::where('termination_id', $product_id)->get();
        $quote = Quote::where('id',$request->quote_id)->first();
        $output = '';
        
       
          foreach ($terminations as $termination) {
          $selected = ($termination->id == $quote->termination) ? 'selected' : '';      
         $output .= '<option value="' . $termination->thickness . '" data-termination-type-id="' . $termination->termination_id . '" ' . $selected . '>' 
         . $termination->thickness . 
         '</option>';
         }
         
        return response()->json(['options' => $output]);
       
   }
   
   
   
   public function quotationview()
   {
        $quotes = Quote::where('customer_id',Auth::User()->id)->whereIn('id', function($query) {
                $query->selectRaw('MAX(id)')
                      ->from('quotes')
                      ->groupBy('quotation_id');
            })
            ->orderBy('id', 'desc')
            ->get();
            
       return view('quotation.view',compact('quotes')) ;
   }
   
   
                                                             
    public function moreView($quotation_id){
        $quotes = Quote::where('quotation_id', $quotation_id)->get();
        $total = Quote::where('quotation_id', $quotation_id)->sum('price'); 
        $quote = $quotes->first();
        return view ('quotation.more_view',compact('quote', 'quotes','total','quotation_id'));
    }
    
    
    public function quotation_edit($quotation_id)
    {
        $quotation_id= base64_decode($quotation_id);
        $quotes = Quote::where('quotation_id', $quotation_id)->get();
        $total = Quote::where('quotation_id', $quotation_id)->sum('price'); 
        $quote = $quotes->first();
        
      //$categories = Category::OrderBy('name','asc')->get();
       $categories = Category::where('name','vidrios')->get();
       $spacercategories=SpacerCategory::OrderBy('name','asc')->get();
       $colors = Color::OrderBy('name','asc')->get();
       return view ('quotation.edit',compact('quote', 'quotes','total','quotation_id','categories','spacercategories','colors'));
      
    }
    
    
   
    
    
    public function quotation_update(Request $request)
    { 
    
        $request->validate([
          'company'=>'required',
          'construction_site'=>'required',
          'address'=>'required',
          'budget'=>'required',
          'version'=>'required',
          'quote_date'=>'required',
          'folio'=>'required',
          'supervisor'=>'required',
          'amount.*' => 'required',
          'element.*' => 'required',
     
        ]
        ,[
            'amount.*.required' => 'Amount field is required',
            'element.*.required' =>'Element field is required',
          
       ]);
       
           
        foreach ($request->quoteId as $index => $nam) 
        {
            $quotationIdDuplicate = Quote::findOrFail($nam);
            $quotation = Quote::findOrFail($nam);
            if(!empty($request->price[$index])) {
            $newQuotation = $quotation->replicate();
            $newQuotation->name = $request->name;
            $newQuotation->company = $request->company;
            $newQuotation->construction_site = $request->construction_site;
            $newQuotation->address = $request->address;
            $newQuotation->budget = $request->budget;
            $newQuotation->version = $request->version;
            $newQuotation->quote_date = $request->quote_date;
            $newQuotation->folio = $request->folio;
            $newQuotation->supervisor = $request->supervisor;
            $newQuotation->quotation_id = $quotationIdDuplicate->quotation_id;
            $newQuotation->customer_id = Auth::id();
            $newQuotation->amount = $request->amount[$index];
            $newQuotation->height = $request->height[$index];
            $newQuotation->width = $request->width[$index];
            $newQuotation->delivery = $request->delivery[$index];
            $newQuotation->element = $request->element[$index];
            $newQuotation->glass_A = $request->glass_A[$index];
            $newQuotation->glass_A_thickness = $request->glass_A_thickness[$index];
            $newQuotation->glass_B = $request->glass_B[$index];
            $newQuotation->glass_B_thickness = $request->glass_B_thickness[$index];
            $newQuotation->separator = $request->separator[$index];
            $newQuotation->thickness_separator = $request->thickness_separator[$index];
            $newQuotation->color_separator = $request->color_separator[$index];
            $newQuotation->termination = $request->termination[$index];
        
   
            if (!empty($request->pieced[$index])) {
                $newQuotation->pieced = $request->pieced[$index];
                $newQuotation->piecedthickness = $request->piecedthickness[$index];
            } else {
                $newQuotation->pieced = null;
                $newQuotation->piecedthickness = null;
            }
        
    
            if (!empty($request->circularcut[$index])) {
                $newQuotation->circularcut = $request->circularcut[$index];
                $newQuotation->circularthickness = $request->circularthickness[$index];
            } else {
                $newQuotation->circularcut = null;
                $newQuotation->circularthickness = null;
            }
            
            $newQuotation->price = $request->price[$index];
            $newQuotation->save();
            }
        } 
        
        return redirect()->route('customer.quotation.view')->with('success', 'Quotation Updated Successfully');
    }







  public function generatePdf($quotation_id){
    $quotes = Quote::where('quotation_id', $quotation_id)->get();
    $total = Quote::where('quotation_id', $quotation_id)->sum('price'); 
    $quote = $quotes->first();  
    $pdf = PDF::loadView('pdf.indexpdf', compact('quote', 'quotes', 'total'));
    return $pdf->download('quotation-'.$quote->folio.'.pdf');
  }
   


 
   
   public function thicknessSeparator(Request $request)
   {
       $spacers=Spacer::where('spacer_category_id',$request->spacerId)->get();
       $output = '';
        foreach ($spacers as $spacer) {
            $output .= '<option value="' . $spacer->thickness . '" data-spacer-type-id="' . $spacer->spacer_category_id . '">' . $spacer->thickness . '</option>'; 
             
        }
        
      return response()->json(['options' => $output]);
   }
   
   
   public function get_edit_thickness_separator(Request $request)
   {
        $spacers=Spacer::where('spacer_category_id',$request->spacerId)->get();
       
        $quote = Quote::where('id',$request->quotation_id)->first();
        
        $output = '';
        foreach ($spacers as $spacer) {
            $selected = ($spacer->thickness == $quote->thickness_separator) ? 'selected' : '';
            $output .= '<option value="' . $spacer->thickness . '" data-spacer-type-id="' . $spacer->spacer_category_id . '" ' . $selected . '>' 
                  . $spacer->thickness . 
                  '</option>';
             
        }
        
      return response()->json(['options' => $output]);
       
       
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
   
   
   public function quotestore(Request $request)
   {
    
        $request->validate([
          'company'=>'required',
          'construction_site'=>'required',
          'address'=>'required',
          'budget'=>'required',
          'version'=>'required',
          'quote_date'=>'required',
          'folio'=>'required',
          'supervisor'=>'required',
          'amount.*' => 'required',
          'element.*' => 'required',
          'glass_A.*' =>'required',
          'glass_A_thickness.*'=>'required',
          'termination_thickness.*'=>'required',
        ]
        ,[
            'amount.*.required' => 'Amount field is required',
            'element.*.required' =>'Element field is required',
            'glass_A.*.required' =>'Glass A field is required',
            'glass_A_thickness.*.required' =>'Glass A thickness field is required',
            'termination_thickness.*.required' =>'Termination thickness field is required'
       ]);
       
    //   if($request->glass_B)
    //   {
          
    //     $request->validate([
    //       'glass_B_thickness.*'=>'required',
    //       'thickness_separator.*'=>'required',
    //     ],
    //     [
    //         'glass_B_thickness.*.required' =>'Glass B thickness field is required',
    //         'thickness_separator.*.required' =>'Thickness separator field is required'
    //     ]);
          
    //   }
        
     
    // $lastId = Quote::max('quotation_id') ?? 1000; 
    // $quotationId = $lastId + 1;
    
    // foreach ($request->name as $index => $nam) {
    //     Quote::create([
            
    //         'name' => $nam,
    //         'company'=>$request->company,
    //         'quotation_id'=>$quotationId,
    //         'construction_site'=>$request->construction_site,
    //         'address'=>$request->construction_site,
    //         'budget'=>$request->budget,
    //         'version'=>$request->version,
    //         'quote_date'=>$request->quote_date,
    //         'folio'=>$request->folio,
    //         'supervisor'=>$request->supervisor,
    //         'customer_id'=>Auth::User()->id,
    //         'amount' => $request->amount[$index],
    //         'height' => $request->height[$index],
    //         'width' => $request->width[$index],
    //         'delivery' =>$request->delivery[$index],
    //         'element' => $request->element[$index],
    //         'glass_A' => $request->glass_A[$index],
    //         'glass_A_thickness' => $request->glass_A_thickness[$index],
    //         'glass_B' => $request->glass_B[$index],
    //         'glass_B_thickness' => $request->glass_B_thickness[$index],
    //         'separator' => $request->separator[$index],
    //         'thickness_separator' => $request->thickness_separator[$index],
    //         'color_separator' => $request->color_separator[$index],
    //         'termination' => $request->termination[$index],
    //         'drilling' => $request->drilling[$index],
    //         'pieced' => $request->pieced[$index],
    //         'piecedthickness'=>$request->piecedthickness[$index],
    //         'pieced' => $request->pieced[$index],
    //         'piecedthickness'=>$request->piecedthickness[$index],
    //         'circularcut' =>$request->circularcut[$index],
    //         'circularthickness'=>$request->circularthickness[$index],
    //         'price'=>$request->price[$index]
    //     ]);
    // }  
        
    $lastId = Quote::max('quotation_id') ?? 1000; 
    $quotationId = $lastId + 1;

    foreach ($request->name as $index => $nam) {
    $pieced = !empty($request->pieced[$index]) ? $request->pieced[$index] : null;
    $piecedthickness = !empty($request->pieced[$index]) ? $request->piecedthickness[$index] : null;


    $circularcut = !empty($request->circularcut[$index]) ? $request->circularcut[$index] : null;
    $circularthickness = !empty($request->circularcut[$index]) ? $request->circularthickness[$index] : null;

        Quote::create([
            'name' => $nam,
            'company'=>$request->company,
            'quotation_id'=>$quotationId,
            'construction_site'=>$request->construction_site,
            'address'=>$request->construction_site,
            'budget'=>$request->budget,
            'version'=>$request->version,
            'quote_date'=>$request->quote_date,
            'folio'=>$request->folio,
            'supervisor'=>$request->supervisor,
            'customer_id'=>Auth::User()->id,
            'amount' => $request->amount[$index],
            'height' => $request->height[$index],
            'width' => $request->width[$index],
            'delivery' =>$request->delivery[$index],
            'element' => $request->element[$index],
            'glass_A' => $request->glass_A[$index],
            'glass_A_thickness' => $request->glass_A_thickness[$index],
            'glass_B' => $request->glass_B[$index],
            'glass_B_thickness' => $request->glass_B_thickness[$index],
            'separator' => $request->separator[$index],
            'thickness_separator' => $request->thickness_separator[$index],
            'color_separator' => $request->color_separator[$index],
            'termination' => $request->termination[$index],
            'pieced' => $pieced,
            'piecedthickness' => $piecedthickness,
            'circularcut' => $circularcut,
            'circularthickness' => $circularthickness,
            'price'=>$request->price[$index]
        ]);
    }

    return redirect()->back()->with('success','Quotation Created Successfully');
      
   }
   
   

   
    
}