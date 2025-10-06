<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bookstore extends Model
{
    protected $fillable = [
        'name',
        'address',
        'phone_number',
        'email',
        'avatar',
        'website',
        'description',
        'businessmantor_id',
    ];

    public function businessmantor()
    {
        return $this->belongsTo(User::class, 'businessmantor_id');
    }

    public function books()
    {
        return $this->hasMany(Book::class);
    }
}
