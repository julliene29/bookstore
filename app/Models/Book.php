<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\OrderItem;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'description',
        'price',
        'quantity',
    ];

public function cartItems()
{
    return $this->hasMany(CartItem::class);
}
public function orderItems()
{
    return $this->hasMany(OrderItem::class);
}
public function users()
{
    return $this->belongsToMany(User::class, 'user_books')
                ->withPivot('quantity', 'purchased_at')
                ->withTimestamps();
}

}