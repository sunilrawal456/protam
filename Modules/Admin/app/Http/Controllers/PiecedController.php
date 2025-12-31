<?php
namespace Modules\Admin\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{Pieced,PiecedTypeDetails};

class PiecedController extends Controller
{
    
    public function index()
    {
       $pieces = Pieced::with('pieceTypeDetails')->latest()->get();
       return view('admin::pieced.index',compact('pieces')) ;
    }
    
    public function create()
    {
       return view('admin::pieced.create') ;
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'name' =>'required',
        ]);
        
        $pieced = Pieced::create([
            'name' => $request->name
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
        
        return redirect()->route('admin.piece.index')->with('success','Piece Created Successfully');
    }
    
  
    public function edit($id)
    {
       $piece = Pieced::with('pieceTypeDetails')->findOrfail(base64_decode($id));
       return view('admin::pieced.edit',compact('piece')) ;
    }
    
    public function update(Request $request,$id)
    {
        $request->validate([
            'name' =>'required',
        ]);
        
    
        $pieced = Pieced::find(base64_decode($id));
        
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
        
      return redirect()->route('admin.piece.index')->with('success','Piece Updated Successfully');
    }
    
    public function delete($id)
    {
        $id = base64_decode($id);
        PiecedTypeDetails::where('pieced_id',$id)->delete();
        Pieced::findOrfail($id)->delete();
        return redirect()->route('admin.piece.index')->with('success','Piece  Deleted Successfully');
    }
    
    
}