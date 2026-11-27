<?php

namespace App\Http\Controllers;

use App\Models\Items;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AddClothesController extends Controller
{
    public function index(){
        return view('addclothes');
    }
    public function add(Request $request){
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
            'name' => 'required|min:5|max:20',
            'desc' => 'required|min:5',
            'price' => 'required|gt:999',
            'stock' => 'required|gt:0'
        ]);
        $image = $request->file('image');
        $imageName = $image->getClientOriginalName();
        Storage::putFileAs('/public/ItemsImage', $image, $imageName);
        $items = new Items([
            'image' => $imageName,
            'name' => $request->name,
            'description' => $request->desc,
            'price' => $request->price,
            'stock' => $request->stock
        ]);
        $items->save();
        return redirect('/addClothes')->with('success', 'Clothes Has Been Added');
    }
}
