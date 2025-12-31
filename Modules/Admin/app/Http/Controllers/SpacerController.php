<?php
namespace Modules\Admin\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{Spacer,SpacerCategory};

class SpacerController extends Controller
{
    public function index()
    {
        $spacers = SpacerCategory::with('spacerdetails')->latest()->get();
        return view('admin::spacer.index',compact('spacers')) ;
    }
    
    public function create()
    {
      $categories=SpacerCategory::Orderby('id','desc')->get();
      return view('admin::spacer.create',compact('categories')) ;
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'spacer_name' =>'required',
        ]);
        
         $spacer = SpacerCategory::create([
            'name' => $request->spacer_name
        ]);
        
        foreach ($request->thickness as $index => $thickness) {
            Spacer::create([
                'spacer_category_id'   => $spacer->id,
                'thickness'       => $thickness,
                'provider_price'  => $request->provider_price[$index],
                'protam_price'    => $request->protam_price[$index],
            ]);
        }


       return redirect()->route('admin.spacer.index')->with('success','Spacer Created Successfully');
    }
    
    
    public function edit($id)
    {
       $spacer = SpacerCategory::with('spacerdetails')->findOrfail(base64_decode($id));
       return view('admin::spacer.edit',compact('spacer')) ;
    }
    
    public function update(Request $request,$id)
    {
      
         $request->validate([
            'spacer_name' =>'required',
        ]);
        
    
        $spacercategory = SpacerCategory::find(base64_decode($id));
        
        $spacercategory->update([
            'name' => $request->spacer_name
        ]);
        
        Spacer::where('spacer_category_id', $spacercategory->id)->delete();
        
         foreach ($request->thickness as $index => $thickness) {
            Spacer::create([
                'spacer_category_id'  => $spacercategory->id,
                'thickness'      => $thickness,
                'provider_price' => $request->provider_price[$index],
                'protam_price'   => $request->protam_price[$index],
            ]);
        }
        
      return redirect()->route('admin.spacer.index')->with('success','Spacer Updated Successfully');
    }
    
    public function delete($id)
    {
        $id= base64_decode($id);
      
        SpacerCategory::findOrfail($id)->delete();
        Spacer::where('spacer_category_id',$id)->delete();
        return redirect()->route('admin.spacer.index')->with('success','Spacer Deleted Successfully');
    }
    
}