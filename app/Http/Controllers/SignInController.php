<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SignInController extends Controller
{
    public function index()
    {
        return view('signin');
    }
    public function login(Request $request){
        $creds = $request->validate([
            'email' => 'required|email:dns',
            'password' => 'required|min:5|max:20'
        ]);
        $remember_me = $request->has('rememberMe') ? true : false;
        if(Auth::attempt($creds, $remember_me)){
            $request->session()->regenerate();
            return redirect()->intended('/home');
        }
        return back()->with('Error', 'Wrong username and password');
    }
}
