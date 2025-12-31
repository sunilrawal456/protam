<?php
namespace Modules\Admin\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{Cuts,CutsDetail};

class CutsController extends Controller
{
    public function index()
    {
        $cuts = Cuts::with('cutsdetails')->latest()->get();
        return view('admin::cuts.index',compact('cuts')) ;
    }
    
    public function create()
    {
      $categories=Cuts::Orderby('id','desc')->get();
      return view('admin::cuts.create',compact('categories')) ;
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'name' =>'required',
        ]);
        
         $cut = Cuts::create([
            'name' => $request->name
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


       return redirect()->route('admin.cuts.index')->with('success','Cuts Created Successfully');
    }
    
    
    public function edit($id)
    {
       $cut = Cuts::with('cutsdetails')->findOrfail(base64_decode($id));
       return view('admin::cuts.edit',compact('cut')) ;
    }
    
    public function update(Request $request,$id)
    {
      
        $request->validate([
            'name' =>'required',
        ]);
        
    
        $cut = Cuts::find(base64_decode($id));
        
        $cut->update([
            'name' => $request->name
        ]);
        
        CutsDetail::where('cuts_id', $cut->id)->delete();
        
         foreach ($request->thickness as $index => $thickness) {
            CutsDetail::create([
                'cuts_id'  => $cut->id,
                'thickness'      => $thickness,
                'provider_price' => $request->provider_price[$index],
                'protam_price'   => $request->protam_price[$index],
               
            ]);
        }
        
      return redirect()->route('admin.cuts.index')->with('success','Cuts Updated Successfully');
    }
    
    public function delete($id)
    {
        $id=base64_decode($id);
        Cuts::where('id',$id)->delete();
        CutsDetail::where('cuts_id',$id)->delete();
        return redirect()->route('admin.cuts.index')->with('success','Cuts Deleted Successfully');
    }
    
}