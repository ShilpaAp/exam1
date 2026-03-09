<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class UserController extends Controller
{
    public function registerform() {
        return view('register');
    }

    public function showlogin() {
        return view('login');
    }

   public function register(Request $request){
        $request->validate([
            'username' => 'required|string|max:50',
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required',
        ]);
        User::create([
            'name' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);
        return redirect()->route('loginform')->with('success','Registation successful');
    }

    public function login(Request $request){
    $request->validate([
        'username' => 'required',
        'password' => 'required',
    ]);

    $user = User::where('name', $request->username)->first();
        if ($user && Hash::check($request->password, $user->password)) {
            
            Session::put('loginId', $user->id);
            Session::put('role', $user->role);

            if($user->role === 'admin'){
                return redirect()->route('adminindex');
            }
            else if($user->role === 'superadmin') {
                return redirect()->route('superadmin');
            }
            else {
               return redirect()->route('userindex');
               
            }
        }
        return back()->with('error', 'Invalid credentials');
    }

    public function logout(){
        Session::forget('loginId');
        return redirect()->route('loginform');
    }


}
