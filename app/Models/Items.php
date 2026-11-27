<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Items extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $primaryKey = 'item_id';
    protected $fillable = ['image', 'name', 'description', 'price', 'stock'];
    public function carts()
    {
        return $this->hasMany(Carts::class, 'item_id', 'item_id')->withTrashed();
    }
    public function TransactionDetails()
    {
        return $this->hasMany(TransactionDetails::class, 'item_id', 'item_id')->withTrashed();
    }
}
