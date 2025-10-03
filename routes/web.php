<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// Frontend Controllers
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController as FrontCategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\CategoryController;

// Admin Controllers
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\BannerController as AdminBannerController;

/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

// Products
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// Categories (Frontend)
Route::get('/category/{slug}', [FrontCategoryController::class, 'show'])->name('category.show');

// Static Pages
Route::view('/about', 'pages.about')->name('about');
Route::view('/contact', 'pages.contact')->name('contact');
Route::view('/blog', 'pages.blog')->name('blog');

/*
|--------------------------------------------------------------------------
| Cart Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add/{product}', [CartController::class, 'add'])->name('add');
    Route::patch('/update/{cartItem}', [CartController::class, 'update'])->name('update');
    Route::delete('/remove/{cartItem}', [CartController::class, 'remove'])->name('remove');
});

/*
|--------------------------------------------------------------------------
| Checkout Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('checkout')->name('checkout.')->group(function () {
    // Step 1: Address
    Route::get('/address', [CheckoutController::class, 'address'])->name('address');
    Route::post('/address', [CheckoutController::class, 'storeAddress'])->name('address.store');

    // Step 2: Shipping
    Route::get('/shipping', [CheckoutController::class, 'shipping'])->name('shipping');
    Route::post('/shipping', [CheckoutController::class, 'storeShipping'])->name('shipping.store');

    // Step 3: Payment
    Route::get('/payment', [CheckoutController::class, 'payment'])->name('payment');
    Route::post('/payment', [CheckoutController::class, 'storePayment'])->name('payment.store');

    // Step 4: Confirm
    Route::get('/confirm', [CheckoutController::class, 'confirm'])->name('confirm');
    Route::post('/complete', [CheckoutController::class, 'completeOrder'])->name('complete');
});

/*
|--------------------------------------------------------------------------
| Profile Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('profile')->name('profile.')->group(function () {
    Route::get('/', [ProfileController::class, 'edit'])->name('edit');
    Route::patch('/', [ProfileController::class, 'update'])->name('update');
    Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
});

/*
|--------------------------------------------------------------------------
| Orders (Frontend - User)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('orders')->name('orders.')->group(function () {
    Route::get('/', [OrderController::class, 'index'])->name('index');
    Route::post('/', [OrderController::class, 'store'])->name('store');
    Route::get('/{order}', [OrderController::class, 'show'])->name('show');
});

/*
|--------------------------------------------------------------------------
| Wishlist / Favorites
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Wishlist
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{id}', [WishlistController::class, 'store'])->name('wishlist.store');
    Route::delete('/wishlist/{id}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');

    // Favorites
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favorites/add/{id}', [FavoriteController::class, 'add'])->name('favorites.add');
    Route::delete('/favorites/remove/{id}', [FavoriteController::class, 'remove'])->name('favorites.remove');
});

/*
|--------------------------------------------------------------------------
| Dashboard Sections
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard/new-arrivals', [DashboardController::class, 'newArrival'])->name('dashboard.newArrival');
Route::get('/dashboard/bestsellers', [DashboardController::class, 'bestseller'])->name('dashboard.bestseller');
Route::get('/dashboard/featured', [DashboardController::class, 'featured'])->name('dashboard.featured');

/*
|--------------------------------------------------------------------------
| Contact Form (Send)
|--------------------------------------------------------------------------
*/
Route::post('/contact-send', function (Request $request) {
    // Example: Save to DB
    /*
    \App\Models\Message::create([
        'name' => $request->name,
        'email' => $request->email,
        'message' => $request->message,
    ]);
    */
    return back()->with('success', 'تم إرسال رسالتك بنجاح!');
})->name('contact.send');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth'])->name('admin.')->group(function () {

    // Dashboard
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Products
    Route::resource('products', AdminProductController::class);
    Route::post('products/{product}/set-new', [AdminProductController::class, 'setNew'])->name('products.setNew');
    Route::post('products/{product}/set-bestseller', [AdminProductController::class, 'setBestseller'])->name('products.setBestseller');
    Route::post('products/{product}/set-featured', [AdminProductController::class, 'setFeatured'])->name('products.setFeatured');

    // Users
    Route::resource('users', AdminUserController::class)->only(['index', 'edit', 'update', 'destroy']);

    // Orders
    Route::resource('orders', AdminOrderController::class)->only(['index', 'show', 'destroy']);
    Route::post('orders/{order}/approve', [AdminOrderController::class, 'approve'])->name('orders.approve');
    Route::post('orders/{order}/reject', [AdminOrderController::class, 'reject'])->name('orders.reject');

    // Categories
    Route::resource('categories', AdminCategoryController::class);

    // Banners
    Route::resource('banners', AdminBannerController::class);
});


Route::get('/addresses', [AddressController::class, 'index'])->name('addresses.index');




Route::prefix('admin')->name('admin.')->middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}/edit', [OrderController::class, 'edit'])->name('orders.edit');
    Route::put('/orders/{order}', [OrderController::class, 'update'])->name('orders.update');

    // Route للموافقة على الطلب
    Route::put('/orders/{order}/approve', [OrderController::class, 'approve'])->name('orders.approve');
});


Route::middleware(['auth'])->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');

    // تعريف route للموافقة على الطلب
    Route::put('/orders/{order}/approve', [OrderController::class, 'approve'])->name('orders.approve');
});
 // رفض الطلب
    Route::put('/orders/{order}/reject', [OrderController::class, 'reject'])->name('orders.reject');
/*
|--------------------------------------------------------------------------
| Addresses Resource
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->resource('addresses', AddressController::class)->except(['index', 'show']);

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';
