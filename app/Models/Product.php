<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'name',
        'description',
        'price',
        'active',
        'quantity',
    ];

    protected $casts = [
        'active' => 'boolean',
        'price' => 'decimal:2',
        'quantity' => 'integer',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function lists()
    {
        return $this->belongsToMany(ShoppingList::class, 'shopping_list_product');
    }

}
