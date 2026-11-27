<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EditProfileController extends Controller
{
    public function index(){
        $user = User::where('user_id', Auth::user()->user_id)->first();
        return view('editProfile')->with('user', $user);
    }
    public function update(Request $request)
    {
        $user = Auth::user()->user_id;
        $this->validate($request, [
            'username' => 'required|unique:users,username,'.$user.',user_id|min:5|max:20',
            'email' => 'required|unique:users,email,'.$user.',user_id|email:dns',
            'phone' => 'required|min:10|max:13',
            'address' => 'required|min:5'
        ]);
        $user = User::where('user_id', Auth::user()->user_id)->first();
        $user->username = $request->username;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->save();
        return redirect('/editProfile')->with('success', 'User has Saved');
    }
}
