<?php

namespace App\Http\Controllers;

use App\Models\Carts;
use App\Models\Items;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClothesDetailController extends Controller
{
    public function index($item_id)
    {
        $item = Items::find($item_id);
        return view('detail.clothes')->with('item', $item);
    }
    public function addCart(Request $request)
    {
        $request->validate([
            'quantity' => 'required|gt:0'
        ]);
        $cart = Carts::firstOrNew([
            'user_id' => Auth::user()->user_id,
            'item_id' => $request->id,
        ], [
            'user_id' => Auth::user()->user_id,
            'item_id' => $request->id,
            'quantity' => 0
        ]);
        $cart->quantity = $cart->quantity + $request->quantity;
        $cart->save();
        return redirect('/clothes/' . $request->id)->with('success', 'Item has been Added to Cart');
    }
    public function deleteClothes(Request $request){
        $item_id = $request->id;
        $item = Items::find($item_id);
        $item->delete();
        return redirect('/home')->with('success', 'Clothes Has Been Deleted');
    }
}
