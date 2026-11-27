<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carts extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'item_id', 'quantity'];
    protected $primaryKey = 'carts_id';
    public function items()
    {
        return $this->belongsTo(Items::class, 'item_id', 'item_id')->withTrashed();
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
