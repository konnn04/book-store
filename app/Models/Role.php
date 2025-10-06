<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'roles';
    
    protected $fillable = ['name', 'description'];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function isAdmin()
    {
        return $this->name === 'Admin';
    }

    public function isBusinessMentor()
    {
        return $this->name === 'Businessmantor';
    }

    public function isCustomer()
    {
        return $this->name === 'Customer';
    }

    public function isGuest()
    {
        return $this->name === 'Guest';
    }
}
