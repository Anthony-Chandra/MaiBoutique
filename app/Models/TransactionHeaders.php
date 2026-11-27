<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionHeaders extends Model
{
    protected $primaryKey = 'transaction_header_id';
    protected $fillable = ['user_id', 'total'];
    public function TransactionDetails()
    {
        return $this->hasMany(TransactionDetails::class, 'transaction_header_id', 'transaction_header_id');
    }
    
}
