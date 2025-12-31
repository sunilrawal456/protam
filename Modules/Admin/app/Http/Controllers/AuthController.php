<?php
namespace Modules\Admin\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{User,Quote};
use Auth;

class AuthController extends Controller
{
    
    public function index()
    {
       return view('admin::login');
    }
   
  
    public function loginCheck(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
           
        ]);
        
        // $credentials = $request->only('email', 'password', 'user_type');
        
        // if (Auth::attempt($credentials)) {
        //      if (Auth::user()->user_type == 1) {
        //         return redirect()->route('admin.dashboard');
        //     } else {
        //         return redirect()->route('customer.dashboard');
        //     }
        // }
        // return redirect("login")->withSuccess('Oppes! You have entered invalid credentials');
        // return back()->withErrors(['Invalid credentials'])->withInput();
        
        
        
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
             if (Auth::user()->user_type == 1) {
               return redirect()->route('admin.dashboard');
             }
        }
           return redirect()->route('login');
  

    
    }   
  
   
    public function dashboard()
    {
        $customerCount = User::where('user_type','2')->count();
        $quotecount = Quote::count();
        return view('admin::dashboard',compact('customerCount','quotecount'));  
    }  
  
  
    public function customerDashboard(){
           $quotes = Quote::count();
           return view('admin::Customerdashboard.customer_dashboard',compact('quotes'));   
    }
  
   
    public function logout(request $request)
    {
        Auth::logout();
        return redirect()->route('customer.login');
    }
}
