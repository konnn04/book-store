<?php

namespace App\Http\ControllerStaff;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class StaffBookstoreController extends Controller
{
    public function index()
    {
        return view('staff.bookstore.index');
    }
    
}
