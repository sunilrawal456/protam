<?php
namespace Modules\Admin\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{Termination,TerminationDetail};

class TerminationController extends Controller
{
    public function index()
    {
        $terminations = Termination::with('terminationdetails')->latest()->get();
        return view('admin::termination.index',compact('terminations')) ;
    }
    
    public function create()
    {
      $termination=Termination::Orderby('id','desc')->get();
      return view('admin::termination.create',compact('termination')) ;
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'name' =>'required',
        ]);
        
         $termination = Termination::create([
            'name' => $request->name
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


       return redirect()->route('admin.finish.index')->with('success','Finish Created Successfully');
    }
    
    
    public function edit($id)
    {
       $termination = Termination::with('terminationdetails')->findOrfail(base64_decode($id));
       return view('admin::termination.edit',compact('termination')) ;
    }
    
    public function update(Request $request,$id)
    {
      
        $request->validate([
            'name' =>'required',
        ]);
        
        $termination = Termination::find(base64_decode($id));
        
        $termination->update([
            'name' => $request->name
        ]);
        
        TerminationDetail::where('termination_id', $termination->id)->delete();
        
         foreach ($request->thickness as $index => $thickness) {
            TerminationDetail::create([
                'termination_id'  => $termination->id,
                'thickness'      => $thickness,
                'provider_price' => $request->provider_price[$index],
                'protam_price'   => $request->protam_price[$index],
            ]);
        }
        
      return redirect()->route('admin.finish.index')->with('success','Termination Updated Successfully');
    }
    
    public function delete($id)
    {
        $id=base64_decode($id);
        Termination::findOrfail($id)->delete();
        TerminationDetail::where('termination_id',$id)->delete();
        return redirect()->route('admin.finish.index')->with('success','Termination Deleted Successfully');
    }
    
}