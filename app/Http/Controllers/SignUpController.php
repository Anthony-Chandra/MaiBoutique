<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SignUpController extends Controller
{
    public function index(){
        return view('signup');
    }
    public function register(Request $request){
        $this->validate($request, [
            'Username' => 'required|unique:users,username|min:5|max:20',
            'Email' => 'required|unique:users,email|email:dns',
            'Password' => 'required|min:5|max:20',
            'PhoneNumber' => 'required|min:10|max:13',
            'Address' => 'required|min:5'
        ]);
        $password = Hash::make($request->get('Password'));
        $user = new User([
            'username' => $request->get('Username'),
            'email' => $request->get('Email'),
            'password' => $password,
            'phone' => $request->get('PhoneNumber'),
            'address' => $request->get('Address')
        ]);
        $user->save();
        return redirect('/signup')->with('success', 'User has been Registered');
    }
}
