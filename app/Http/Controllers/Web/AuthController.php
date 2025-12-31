<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\{User,Quote,Category};

class AuthController extends Controller
{
    // Customer Login
    public function customerLogin(Request $request)
    {
        if($request->isMethod('post')) {
            $credentials = $request->validate([
                'username' => 'required',
                'password' => 'required',
               
            ]);
            
            if(Auth::attempt(['user_name'=>$request->username, 'password'=>$request->password])){
                $user = auth()->user();
                if($user->user_type == 2){
                 $redirectRoute = $user->user_type == 2 ? 'customer.dashboard' : 'customer.login';
                }
                if($user->user_type == 1)
                {
                    $redirectRoute = $user->user_type == 1 ? 'admin.dashboard' : 'customer.login';
                }
                
                return redirect()->route($redirectRoute);
            }
            
             return back()->withErrors(['Invalid credentials'])->withInput();
            
            // return back()->withErrors()->withInput('Invalid Credentials');
        }
        
        return view('customer_login');
    }
    
    // Dashboard page
    public function customerDashboard()
    {
        $customerCount = User::where('user_type','2')->count();
        $quoteCount = Quote::where('customer_id',Auth::User()->id)->count();
        return view('dashboard',compact('customerCount','quoteCount'));  
    }
    
    // Logout
    public function customerLogout()
    {
        Auth::logout();
        return redirect()->route('customer.login');
    }
    
    // Profile
    public function customerProfile()
    {
        $customerDetails = auth()->user();
        return view('customer_profile',compact('customerDetails'));
    }
    
    // quotation
   
}
