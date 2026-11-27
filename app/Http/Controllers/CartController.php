<?php

namespace App\Http\Controllers;

use App\Models\Carts;
use App\Models\Items;
use App\Models\TransactionDetails;
use App\Models\TransactionHeaders;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $user = Auth::user()->user_id;
        $carts = Carts::where('user_id', '=', $user)->simplepaginate(8);
        // var_dump('aaaaaaaaaa'.$carts[0]->items->name);
        $carts->totalQty = 0;
        $carts->totalPrice = 0;
        foreach ($carts as $cart) {
            $carts->totalPrice += $cart->items->price*$cart->quantity;
            $carts->totalQty += $cart->quantity;
        }
        return view('cart')->with('carts', $carts);
    }
    public function detailCart($item_id){
        $item = Items::find($item_id);
        $cart = Carts::where('user_id', Auth::user()->user_id)
        ->where('item_id', $item_id)
        ->first();
        $item->quantity = $cart->quantity;
        return view('detail.cart')->with('item', $item);
    }
    public function updateCart(Request $request)
    {
        $cart = Carts::where('user_id', Auth::user()->user_id)
            ->where('item_id', $request->id)
            ->first();
        $cart->quantity = $request->quantity;
        $cart->save();
        return redirect('/detailCart/'.$request->id)->with('success', 'Cart Has Been Updated');
    }
    public function deleteCart($carts_id){
        $cart = Carts::where('carts_id', $carts_id)->delete();
        return redirect('/cart')->with('success', 'Item Has Been Deleted');
    }
    public function checkOut(Request $request){
        $carts = Carts::where('user_id', Auth::user()->user_id)->get();
        $request->validate([
            'totalPrice' => 'required|gt:0',
        ]);
        $flag = 0;
        foreach($carts as $cart){
            $item = Items::where('item_id', $cart->item_id)->first();
            if($item->stock < $cart->quantity){
                return redirect('/cart')->with('Error', "The bought item (".$item->name.") is more than stock");
            }
        }
        $TransactionHeader = new TransactionHeaders([
            'user_id' => Auth::user()->user_id,
            'total' => $request->totalPrice
        ]);
        $TransactionHeader->save();
        foreach ($carts as $cart) {
            $item = Items::where('item_id', $cart->item_id)->first();
            $item->stock = $item->stock - $cart->quantity;
            $item->save();
            $TransactionDetails = new TransactionDetails([
                'transaction_header_id' => $TransactionHeader->transaction_header_id,
                'user_id' => Auth::user()->user_id,
                'item_id' => $cart->item_id,
                'quantity' => $cart->quantity,
                'subtotal' => $cart->items->price*$cart->quantity,
            ]);
            $TransactionDetails->save();
            $test = Carts::where('carts_id', $cart->carts_id)->delete();
        }
        return redirect('/cart')->with('success', 'Cart Has Been Checked Out');
    }
}
