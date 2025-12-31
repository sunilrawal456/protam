<?php
namespace Modules\Admin\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{Customer,User};
use Illuminate\Support\Facades\Hash;
use Auth;

class CustomerController extends Controller
{
    
    public function index(){
        $users = User::where('user_type','2')->OrderBy('id','desc')->get();    
        return view('admin::customer.index',compact('users')) ;
   }
    
    public function create()
    {
        return view('admin::customer.create');
    }
    
    public function store(Request $request)
    {
    //   dd($request->all());
      
        $request->validate([
            'first_name' =>'required|string|max:50',
            'last_name' =>'required|string|max:50',
            'user_name' => ['required', 'regex:/^[A-Za-z0-9_]+$/', 'max:50'],
            'company'       => 'required|string|max:255',
            'email'         => 'required|email|max:255',
            'tax_id'        => 'required|string|max:50',
            'address'       => 'required|string|max:255',
            'commune'       => 'required|string|max:100',
            'price_factor'  => 'required|numeric|min:0',
            // 'password'      => 'required|string',
        ]);
        
        User::create([
            'name' =>$request->first_name,
            'last_name' =>$request->last_name,
            'user_name'=>$request->user_name,
            'email'=>$request->email,
            'company_name'=>$request->company,
            'tax_id'=>$request->tax_id,
            'address'=>$request->address,
            'commune'=>$request->commune,
            'prime_factor'=>$request->price_factor,
            'password'=>Hash::make($request->password),
            'user_type' =>2
       ]);
       
       return redirect()->route('customer')->with('success','Customer added sucessfully');
    }
    
    public function view( $id){
       
        $customer = User::findOrFail($id);
        return view('admin::customer.view', compact('customer'));
   
    }
    
    
    public function edit($id)
    {
        $customer = User::findOrFail($id);
  
        return view('admin::customer.edit', compact('customer'));
    }
    
    
    public function customerupdate(Request $request,$id)
    {
    
        $request->validate([
            'first_name' =>'required|string|max:50',
            'last_name' =>'required|string|max:50',
            'user_name' => ['required', 'regex:/^[A-Za-z0-9_]+$/', 'max:50'],
            'company'       => 'required|string|max:255',
            'email'         => 'required|email|max:255',
            'tax_id'        => 'required|string|max:50',
            'address'       => 'required|string|max:255',
            'commune'       => 'required|string|max:100',
            'prime_factor'  => 'required|numeric|min:0',
            
        ]);
          
        
  
            $user = User::findOrFail($id);
            $updateData = [
                'name' =>$request->first_name,
                'last_name' =>$request->last_name,
                'user_name'=>$request->user_name,
                'email'=>$request->email,
                'company_name'=>$request->company,
                'tax_id'=>$request->tax_id,
                'address'=>$request->address,
                'commune'=>$request->commune,
                'prime_factor'=>$request->prime_factor,
                'password'=>Hash::make($request->password),
         
            ];
            
           $user->update($updateData);
           return redirect()->route('customer')->with('success','Customer added sucessfully');
        
     }
    
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('customer')->with('success', 'User deleted successfully');
    }
    
   
    public function customerProfile(){
        $userid = Auth()->id();
        $customer = User::where('id',$userid)->first();
        return view('admin::Customerdashboard.customer_profile',compact('customer'));
    }
    
    public function setting(){
        return view('admin::Customerdashboard.customer_seting');
    }
    
    
 }
