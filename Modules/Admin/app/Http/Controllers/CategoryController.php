<?php
namespace Modules\Admin\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{Category};

class CategoryController extends Controller
{
    public function index()
    {
       $categories=Category::OrderBy('id','desc')->get();
       return view('admin::category.index',compact('categories')) ;
    }
    
    public function create()
    {
       return view('admin::category.create') ;
    }
    
    public function store(Request $request)
    {
        $request->validate([
        'name' =>'required'    
        ]);
        
        Category::create([
            'name'=>$request->name,
        ]);
        
        return redirect()->route('admin.category.index')->with('success','Category Created Successfully');
    }
    
    
    public function edit($id)
    {
       $category = Category::findOrfail(base64_decode($id));
       return view('admin::category.edit',compact('category')) ;
    }
    
    public function update(Request $request,$id)
    {
        // dd($request->name);
       
        $request->validate([
         'name' =>'required'    
        ]);
        
        Category::find(base64_decode($id))->update([
            'name'=>$request->name,
        ]);
        
        
        
      return redirect()->route('admin.category.index')->with('success','Category Updated Successfully');
    }
    
    public function delete($id)
    {
        Category::findOrfail(base64_decode($id))->delete();
        return redirect()->route('admin.category.index')->with('success','Category Deleted Successfully');
    }
    
    
    public function uploadbulkdata_index()
    {
      return view('admin::bulkdata.index') ;
    }
    
    public function uploaddata(Request $request)
    {
        
    }
    
}