<?php

namespace App\Http\Controllers;

use App\Models\Items;
use App\Models\TransactionDetails;
use App\Models\TransactionHeaders;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HistoryController extends Controller
{
    public function index(){
        $transaction_header = TransactionHeaders::where('user_id', Auth::user()->user_id)->get();
        return view('history')->with('TransactionHeader', $transaction_header);
    }
}
