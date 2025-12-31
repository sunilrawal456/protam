<?php
namespace Modules\Admin\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{Category,Product,GlassType, GlassTypeDetails,SpacerCategory,Spacer,Termination,TerminationDetail,Cuts,CutsDetail,Pieced,PiecedTypeDetails};
use App\Imports\GlassPriceImport;
use Maatwebsite\Excel\Facades\Excel;


class GlassTypeController extends Controller
{
   
    public function index(Request $request)
    {
        $selectedCategory = $request->input('category');
        $query = GlassType::with('glassTypeDetails');
        if ($selectedCategory) {
            $query->where('category_id', $selectedCategory);
        }
        $glassTypes = $query->latest()->get();
        $categories = Category::orderBy('name', 'asc')->get();
        return view('admin::glasstype.index', compact('glassTypes', 'categories','selectedCategory'));
    }
    
    
 
    public function create()
    {
       $categories =  Category::Orderby('name','asc')->get();
       return view('admin::glasstype.create',compact('categories')) ;
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'name' =>'required',
            'category'=>'required',
        ]);
        
     
        
            $glassType = GlassType::create([
                'name' => $request->name,
                'category_id' =>$request->category,
           ]);
            
     
            foreach ($request->thickness as $index => $thickness) {
                $protamPrice = str_replace(',', '', $request->protam_price[$index]);
                $provider_price = str_replace(',', '', $request->provider_price[$index]);
                GlassTypeDetails::create([
                    'glass_type_id' => $glassType->id,
                    'thickness' => $thickness,
                    'protam_price' => $protamPrice,
                    'provider_price' =>$provider_price
                ]);
            }
        
       
               
                if($request->category =='Espaciador')
                {
                     
                    $spacer = SpacerCategory::create([
                        'name' => $request->spacer_name,
                       
                    ]);
                    
                    foreach ($request->thickness as $index => $thickness) {
                        
                         $protamPrice = str_replace(',', '', $request->protam_price[$index]);
                         $provider_price = str_replace(',', '', $request->provider_price[$index]);
                        
                        Spacer::create([
                            'spacer_category_id'   => $spacer->id,
                            'thickness'       => $thickness,
                            'protam_price' => $protamPrice,
                            'provider_price' =>$provider_price
                        ]);
                    }
                             
                }
                
                
                
                
                if($request->category =='Terminaciones')
                {
                     
                     $termination = Termination::create([
                            'name' => $request->name,
                            
                        ]);
                        
                        foreach ($request->thickness as $index => $thickness) {
                            $protamPrice = str_replace(',', '', $request->protam_price[$index]);
                            $provider_price = str_replace(',', '', $request->provider_price[$index]);
                            TerminationDetail::create([
                                'termination_id'   => $termination->id,
                                'thickness'       => $thickness,
                                'protam_price' => $protamPrice,
                                'provider_price' =>$provider_price
                            ]);
                        }

                             
                }
                
                
                
                
                
                if($request->category =='Perforado')
                {
                     
                        $cut = Cuts::create([
                            'name' => $request->name,
                            
                        ]);
                        
                        foreach ($request->thickness as $index => $thickness) {
                            $protamPrice = str_replace(',', '', $request->protam_price[$index]);
                            $provider_price = str_replace(',', '', $request->provider_price[$index]);
                            CutsDetail::create([
                                'cuts_id'         =>$cut->id,
                                'thickness'       =>$thickness,
                                'provider_price'  =>$protamPrice,
                                'protam_price'    =>$provider_price
                            ]);
                        }
                        
                        
                        $pieced = Pieced::create([
                            'name' => $request->name,
                            
                        ]);
                        
                        foreach ($request->thickness as $index => $thickness) {
                            $protamPrice = str_replace(',', '', $request->protam_price[$index]);
                            $provider_price = str_replace(',', '', $request->provider_price[$index]);
                            PiecedTypeDetails::create([
                                'pieced_id'       => $pieced->id,
                                'thickness'       => $thickness,
                                'provider_price'  =>$protamPrice,
                                'protam_price'    =>$provider_price
                            ]);
                        }

                             
                }
                
        return redirect()->route('admin.product.index')->with('success','Glass Type Created Successfully');
    }
    
  
    public function edit($id)
    {
       $categories =  Category::Orderby('name','asc')->get();
       $glassType = GlassType::with('glassTypeDetails')->findOrfail(base64_decode($id));
       return view('admin::glasstype.edit',compact('glassType','categories')) ;
    }
    
    public function update(Request $request,$id)
    {
        
        $request->validate([
            'name' =>'required',
            'category'=>'required',
        ]);
        
        
        if($request->category =='Vidrios'||$request->category =='Espaciador'||$request->category =='Terminaciones'||$request->category =='Perforado')
        {
    
            $glassType = GlassType::find(base64_decode($id));
            $glassType->update([
                'name' => $request->name,
                'category_id' =>$request->category,
            ]);
            
            $glassTypeDetails = GlassTypeDetails::where('glass_type_id', $glassType->id)->delete();
            
             foreach ($request->thickness as $index => $thickness) {
                GlassTypeDetails::create([
                    'glass_type_id'  => $glassType->id,
                    'thickness'      => $thickness,
                    'provider_price' => $request->provider_price[$index],
                    'protam_price'   => $request->protam_price[$index],
                ]);
            }
        
        }
        
        
        if($request->category =='Espaciador')
        {
           
            $oldName = GlassType::where('id', base64_decode($id))->value('name');
            $spacercategory = SpacerCategory::where('name', $oldName)->first();
            if ($spacercategory) {
                $spacercategory->update([
                    'name' => $request->name
                ]);
                Spacer::where('spacer_category_id', $spacercategory->id)->delete();
                foreach ($request->thickness as $index => $thickness) {
                    Spacer::create([
                        'spacer_category_id' => $spacercategory->id,
                        'thickness'          => $thickness,
                        'provider_price'     => $request->provider_price[$index],
                        'protam_price'       => $request->protam_price[$index],
                    ]);
                }
            }

        }
        
        
        
        
        if($request->category =='Terminaciones')
        {
           
            
            $oldName = GlassType::where('id', base64_decode($id))->value('name');
            $spacercategory = Termination::where('name', $oldName)->first();
            if($spacercategory) {
                $spacercategory->update([
                    'name' => $request->name
                ]);
                TerminationDetail::where('termination_id', $spacercategory->id)->delete();
                foreach ($request->thickness as $index => $thickness) {
                    TerminationDetail::create([
                    'termination_id'  => $spacercategory->id,
                    'thickness'      => $thickness,
                    'provider_price' => $request->provider_price[$index],
                    'protam_price'   => $request->protam_price[$index],
                    ]);
                }
            }

        }
        
        
        
        if($request->category =='Perforado')
        {
            
            $oldName = GlassType::where('id', base64_decode($id))->value('name');
            $pieced = Pieced::where('name', $oldName)->first();
            if ($pieced) {
                $pieced->update([
                    'name' => $request->name
                ]);
                $pieceTypeDetails = PiecedTypeDetails::where('pieced_id', $pieced->id)->delete();
                foreach ($request->thickness as $index => $thickness) {
                    PiecedTypeDetails::create([
                    'pieced_id'      => $pieced->id,
                    'thickness'      => $thickness,
                    'provider_price' => $request->provider_price[$index],
                    'protam_price'   => $request->protam_price[$index],
                    ]);
                }
            }
            
            
            $oldName = GlassType::where('id', base64_decode($id))->value('name');
            $pieced = Cuts::where('name', $oldName)->first();
            if ($pieced) {
                $pieced->update([
                    'name' => $request->name
                ]);
                $pieceTypeDetails = CutsDetail::where('cuts_id', $pieced->id)->delete();
                foreach ($request->thickness as $index => $thickness) {
                    CutsDetail::create([
                    'cuts_id'  => $pieced->id,
                    'thickness'      => $thickness,
                    'provider_price' => $request->provider_price[$index],
                    'protam_price'   => $request->protam_price[$index],
                    ]);
                }
            }
            
        }
        
     return redirect()->route('admin.product.index')->with('success','Glass Type Updated Successfully');
    }
    
    public function delete($id)
    {
        $id=base64_decode($id);
        GlassType::findOrfail($id)->delete();
        GlassTypeDetails::where('glass_type_id',$id)->delete();
        return redirect()->route('admin.product.index')->with('success','Glass Type Deleted Successfully');
    }
    
    
    
    
    // import datat through excel
    
    
    public function importData(request $request){
        
            $request->validate([
                'file' => 'nullable|mimes:xlsx,xls'
            ]);
        
        //   return "hello";
            Excel::import(new GlassPriceImport, $request->file('excel_file'));
            
        
      return redirect()->route('admin.product.index');

        
    }
    
    
    
    
    
}