<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class EditPasswordController extends Controller
{

    public function index(){
        return view('editPassword');
    }
    public function update(Request $request)
    {
        $user = Auth::user()->user_id;
        $this->validate($request, [
            'oldPassword' => 'required|min:5|max:20',
            'newPassword' => 'required|min:5|max:20'
        ]);
        $user = User::where('user_id', Auth::user()->user_id)->first();
        if(Hash::check($request->oldPassword, $user->password)){
            $user->password = Hash::make($request->newPassword);
            $user->save();
            return redirect('/editPassword')->with('success', 'User Password has been Saved');
        }else{
            return redirect('/editPassword')->with('Error', 'Wrong Old Password');
        }
    }
}

