<?php
namespace Modules\Admin\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\{Color};

class ColorController extends Controller
{
    public function index()
    {
       $colors =Color::latest()->get();
       return view('admin::color.index',compact('colors')) ;
    }
    
    public function create()
    {
        return view('admin::color.create') ;
    }
    
    public function store(Request $request)
    {
        $request->validate([
          'name' =>'required',
        ]);
        
        Color::create([
           'name' => $request->name,
       ]);
       
      return redirect()->route('admin.color.index')->with('success','Color Created Successfully');
    }
    
  
    public function edit($id)
    {
       $color = Color::findOrfail(base64_decode($id));
       return view('admin::color.edit',compact('color')) ;
    }
    
    public function update(Request $request,$id)
    {
        $request->validate([
           'name' =>'required',
        ]);
        
       
        Color::findOrfail(base64_decode($id))->update([
            'name' => $request->name,
       ]);
        
      return redirect()->route('admin.color.index')->with('success','Color Updated Successfully');
    }
    
    public function delete($id)
    {
        Color::findOrfail(base64_decode($id))->delete();
        return redirect()->route('admin.color.index')->with('success','Color Deleted Successfully');
    }
    
    
    
    
   
    
}