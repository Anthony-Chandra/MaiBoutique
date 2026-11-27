<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index(){
        $user = User::where('user_id', Auth::user()->user_id)->first();
        return view('profile')->with('user', $user);
    }
}
