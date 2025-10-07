<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'author',
        'publisher',
        'publication_date',
        'isbn',
        'price',
        'cover_image',
        'description',
        'stock_quantity',
        'bookstore_id',
        'sales_count'
    ];

    public function bookstore()
    {
        return $this->belongsTo(Bookstore::class);
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_items', 'book_id', 'order_id')
                    ->withPivot('quantity', 'price')
                    ->withTimestamps();
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'book_category', 'book_id', 'category_id')->withTimestamps();
    }

}
