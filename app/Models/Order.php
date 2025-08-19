<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'tanggal', 'total'
    ];

    // Relasi ke user
    public function user() {
        return $this->belongsTo(User::class);
    }

    // Relasi ke product melalui pivot
    public function products() {
        return $this->belongsToMany(Product::class, 'order_product')
                    ->withPivot('jumlah', 'harga_satuan')
                    ->withTimestamps();
    }
}
