<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Client\BookController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\CartController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('cart/add/{bookId}', [CartController::class, 'add'])->name('cart.add');
    Route::delete('cart/remove/{bookId}', [CartController::class, 'remove'])->name('cart.remove');
    Route::patch('cart/update/{bookId}', [CartController::class, 'update'])->name('cart.update');
    Route::post('cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
    Route::post('cart/clear', [CartController::class, 'clear'])->name('cart.clear');
});

Route::resource('books', BookController::class);

Route::prefix('customer')->name('customer.')->group(function () {
    Route::get('login', [CustomerAuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [CustomerAuthController::class, 'login']);
    Route::get('register', [CustomerAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('register', [CustomerAuthController::class, 'register']);
    Route::get('verify-otp', [CustomerAuthController::class, 'showVerifyOtpForm'])->name('verify-otp');
    Route::post('verify-otp', [CustomerAuthController::class, 'verifyOtp']);
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('dashboard', function () {
        $totalUsers = \App\Models\User::count();
        $totalBookstores = \App\Models\Bookstore::count();
        $totalBooks = \App\Models\Book::count();
        $totalOrders = \App\Models\Order::count();
        $recentOrders = \App\Models\Order::with('customer')->latest()->take(5)->get();
        $topBooks = \App\Models\Book::orderBy('sales_count', 'desc')->take(5)->get();
        
        return view('admin.dashboard', compact('totalUsers', 'totalBookstores', 'totalBooks', 'totalOrders', 'recentOrders', 'topBooks'));
    })->name('dashboard');
    
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
    Route::resource('roles', \App\Http\Controllers\Admin\RoleController::class);
    Route::resource('bookstores', \App\Http\Controllers\Admin\BookstoreController::class);
    Route::resource('books', \App\Http\Controllers\Admin\BookController::class);
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);
    Route::resource('orders', \App\Http\Controllers\Admin\OrderController::class);
});

Route::prefix('staff')->name('staff.')->middleware(['auth', 'staff'])->group(function () {
    Route::get('dashboard', function () {
        $bookstore = \App\Models\Bookstore::where('businessmantor_id', auth()->id())->first();
        $totalBooks = $bookstore ? $bookstore->books()->count() : 0;
        $totalSales = $bookstore ? $bookstore->books()->sum('sales_count') * $bookstore->books()->avg('price') : 0;
        $pendingOrders = 0; 
        $totalReviews = $bookstore ? $bookstore->books()->withCount('reviews')->get()->sum('reviews_count') : 0;
        $recentOrders = []; 
        $topBooks = $bookstore ? $bookstore->books()->orderBy('sales_count', 'desc')->take(5)->get() : [];
        
        return view('staff.dashboard', compact('bookstore', 'totalBooks', 'totalSales', 'pendingOrders', 'totalReviews', 'recentOrders', 'topBooks'));
    })->name('dashboard');
    
    Route::get('bookstore/edit', [\App\Http\Controllers\Staff\BookstoreController::class, 'edit'])->name('bookstore.edit');
    Route::put('bookstore', [\App\Http\Controllers\Staff\BookstoreController::class, 'update'])->name('bookstore.update');
    Route::get('bookstore/create', [\App\Http\Controllers\Staff\BookstoreController::class, 'create'])->name('bookstore.create');
    Route::post('bookstore', [\App\Http\Controllers\Staff\BookstoreController::class, 'store'])->name('bookstore.store');
    
    Route::resource('books', \App\Http\Controllers\Staff\BookController::class);
    Route::resource('orders', \App\Http\Controllers\Staff\OrderController::class);
    Route::get('reports', function () { return view('staff.reports'); })->name('reports');
});

require __DIR__.'/auth.php';
