<?php

namespace App\Http\Controllers;

use App\Models\Items;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(){
        return view('search')->with('items', null);
    }
    public function value(Request $request)
    {
        $items = Items::where('name', 'like', "%".$request->search."%")->simplepaginate(8);
        return view('search')->with('items', $items);
    }
}
