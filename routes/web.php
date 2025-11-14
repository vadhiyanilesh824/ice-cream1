<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\App;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;

/*
|--------------------------------------------------------------------------
| Public Pages
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::view('/about', 'pages.about')->name('about');
Route::view('/services', 'pages.services')->name('services');
Route::view('/blog', 'pages.blog')->name('blog');

// Contact page show
Route::get('/contact', [ContactController::class, 'show'])->name('contact');
// Contact form submit
Route::post('/contact-submit', [ContactController::class, 'submit'])->name('contact.submit');

// Icecream products page with filters (FrontendController)
Route::get('/icecream', [FrontendController::class, 'icecream'])->name('icecream');

/*
|--------------------------------------------------------------------------
| Language Switcher
|--------------------------------------------------------------------------
*/
Route::get('/language/{locale}', function (string $locale) {
    if (in_array($locale, ['en', 'gu'])) {
        App::setLocale($locale);
        session()->put('locale', $locale);
    }
    return redirect()->back();
})->name('language.switch');

/*
|--------------------------------------------------------------------------
| Newsletter / Contact mini forms
|--------------------------------------------------------------------------
*/
Route::post('/contact/submit', function () {
    return back()->with('success', 'Thank you for your message!');
})->name('contact.submit');

Route::post('/newsletter/subscribe', function () {
    return back()->with('success', 'Thank you for subscribing to our newsletter!');
})->name('newsletter.subscribe');

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/
Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'login');
    Route::post('/logout', 'logout')->name('logout');
});

Route::controller(RegisterController::class)->group(function () {
    Route::get('/register', 'showRegistrationForm')->name('register');
    Route::post('/register', 'register');
});

/*
|--------------------------------------------------------------------------
| Authenticated (Admin) Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('/brand', BrandController::class);
    Route::resource('/category', CategoryController::class);
    Route::resource('/product', ProductController::class);
});

/*
|--------------------------------------------------------------------------
| Orders
|--------------------------------------------------------------------------
*/
Route::get('/order/confirm/{id}', [OrderController::class, 'create'])->name('order.confirm');
Route::get('/orders', [OrderController::class, 'index'])->name('order.index');
Route::get('/order/{id}', [OrderController::class, 'show'])->name('order.show');
Route::put('/orders/{id}/complete', [OrderController::class, 'markComplete'])->name('order.complete');
// ❗ Reject route OrderController me hona chahiye, CartController se hata do agar galti se diya hai
Route::put('/orders/{id}/reject', [OrderController::class, 'reject'])->name('order.reject');
Route::post('/order/store', [OrderController::class, 'store'])->name('order.store');

/*
|--------------------------------------------------------------------------
| Cart
|--------------------------------------------------------------------------
*/

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');

// Customer form page
Route::get('/cart/customer', [CartController::class, 'customer'])->name('cart.customer');

// Save customer & create order
Route::post('/cart/customer/save', [CartController::class, 'saveCustomer'])->name('cart.customer.save');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
