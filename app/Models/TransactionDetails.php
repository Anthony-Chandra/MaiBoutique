<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionDetails extends Model
{
    protected $primaryKey = 'transaction_details_id';
    protected $fillable = ['transaction_header_id', 'item_id', 'quantity', 'subtotal'];
    public function TransactionHeaders()
    {
        return $this->belongsTo(TransactionHeaders::class, 'transaction_header_id', 'transaction_header_id');
    }
    public function items()
    {
        return $this->hasOne(Items::class, 'item_id', 'item_id')->withTrashed();
    }
}
