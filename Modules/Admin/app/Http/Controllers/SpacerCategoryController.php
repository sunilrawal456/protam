<?php
namespace Modules\Admin\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{SpacerCategory};

class SpacerCategoryController extends Controller
{
    public function index()
    {
      $categories=SpacerCategory::OrderBy('id','desc')->get(); 
      return view('admin::spacercategory.index',compact('categories')) ;
    }
    
    public function create()
    {
      return view('admin::spacercategory.create') ;
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'name' =>'required',
        ]);
        
        SpacerCategory::create([
            'name'=>$request->name,
        ]);
        
        return redirect()->route('admin.spacercategory.index')->with('success','Spacer Category Created Successfully');
    }
    
    
    public function edit($id)
    {
        $spacerCategory = SpacerCategory::findOrfail(base64_decode($id));
       return view('admin::spacercategory.edit',compact('spacerCategory')) ;
    }
    
    public function update(Request $request,$id)
    {
      
        $request->validate([
            'name' =>'required',
        ]);
        
        SpacerCategory::find(base64_decode($id))->update([
            'name'=>$request->name,
        ]);
        
      return redirect()->route('admin.spacercategory.index')->with('success','Spacer Category Updated Successfully');
    }
    
    public function delete($id)
    {
        SpacerCategory::findOrfail(base64_decode($id))->delete();
        return redirect()->route('admin.spacercategory.index')->with('success','Spacer Category Deleted Successfully');
    }
    
}