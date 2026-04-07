<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminMessageController;
use App\Http\Controllers\PropertyInquiryController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Models\Property;

// Authentication Routes
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [RegisterController::class, 'register']);

// Public Routes
Route::get('/', function () {
    $properties = Property::with(['images', 'favoritedBy' => function($query) {
        $query->where('user_id', auth()->id());
    }])
    ->where('status', 'available')
    ->orderBy('created_at', 'desc')
    ->take(3)
    ->get();
    
    return view('welcome', compact('properties'));
})->name('welcome');

Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
Route::get('/prodashboard', [PropertyController::class, 'prodashboard'])->name('properties.prodashboard');
Route::get('/properties/{property}', [PropertyController::class, 'show'])->name('properties.show');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/faq', function () {
    return view('faq');
})->name('faq');

Route::get('/forex', function () {
    return view('forex');
})->name('forex');

Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

// Authenticated Routes
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Properties
    Route::get('/properties/search', [PropertyController::class, 'search'])->name('properties.search');
    Route::post('/properties/{property}/favorite', [FavoriteController::class, 'favorite'])->name('properties.favorite');
    Route::delete('/properties/{property}/favorite', [FavoriteController::class, 'unfavorite'])->name('properties.unfavorite');
    
    // Order Creation Routes
    Route::get('/properties/{property}/order/create', [PropertyController::class, 'createOrder'])->name('orders.create');
    Route::get('/properties/{property}/order/create-booking', [PropertyController::class, 'createOrder'])->name('orders.create_booking');
    Route::get('/properties/{property}/order/create-rental', [PropertyController::class, 'createOrder'])->name('orders.create_rental');
    Route::get('/properties/{property}/order/create-purchase', [PropertyController::class, 'createOrder'])->name('orders.create_purchase');
    Route::post('/properties/{property}/order', [PropertyController::class, 'storeOrder'])->name('orders.store');
    
    // Favorites
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');

    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{property}', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/remove/{cart}', [CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

    // Orders
    Route::get('/orders', [OrderController::class, 'orders'])->name('orders.index');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/orders/{order}/sign', [OrderController::class, 'sign'])->name('orders.sign');
    Route::post('/orders/{order}/pay', [OrderController::class, 'pay'])->name('orders.pay');

    // Property Inquiries
    Route::post('/properties/{property}/inquiry', [PropertyInquiryController::class, 'store'])->name('properties.inquiry.store');
    Route::get('/inquiries', [PropertyInquiryController::class, 'index'])->name('inquiries.index');

    // Transactions
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');

    // Messages
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
    Route::post('/messages/{message}/read', [MessageController::class, 'markAsRead'])->name('messages.read');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Properties
    Route::get('/properties/create', [PropertyController::class, 'create'])->name('properties.create');
    Route::post('/properties', [PropertyController::class, 'store'])->name('properties.store');
    Route::get('/properties/{property}/edit', [PropertyController::class, 'edit'])->name('properties.edit');
    Route::put('/properties/{property}', [PropertyController::class, 'update'])->name('properties.update');
    Route::delete('/properties/{property}', [PropertyController::class, 'destroy'])->name('properties.destroy');
});

// Debug route - temporary
Route::get('/debug/check-admin', function() {
    if (!auth()->check()) {
        return 'Not logged in';
    }
    $user = auth()->user();
    return [
        'is_logged_in' => true,
        'user_id' => $user->id,
        'name' => $user->name,
        'role' => $user->role,
        'is_admin' => $user->is_admin,
        'is_admin_method' => $user->isAdmin()
    ];
});

// Admin Routes
Route::middleware(['auth', 'admin'])->group(function () {
    // Admin Dashboard
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    
    // Property Management
    Route::prefix('admin/properties')->name('admin.properties.')->group(function () {
        Route::get('/', function() {
            return redirect()->route('properties.prodashboard');
        })->name('index');
        Route::get('/create', [PropertyController::class, 'create'])->name('create');
        Route::post('/', [PropertyController::class, 'store'])->name('store');
        Route::get('/{property}', [PropertyController::class, 'show'])->name('show');
        Route::get('/{property}/edit', [PropertyController::class, 'edit'])->name('edit');
        Route::put('/{property}', [PropertyController::class, 'update'])->name('update');
        Route::delete('/{property}', [PropertyController::class, 'destroy'])->name('destroy');
    });

    // Order Management
    Route::get('/admin/orders', [OrderController::class, 'adminIndex'])->name('admin.orders.index');
    Route::post('/admin/orders/{order}/approve', [OrderController::class, 'approve'])->name('admin.orders.approve');
    Route::post('/admin/orders/{order}/reject', [OrderController::class, 'reject'])->name('admin.orders.reject');
    Route::post('/admin/orders/{order}/document', [OrderController::class, 'uploadDocument'])->name('admin.orders.document');
    Route::post('/admin/orders/{order}/sign', [OrderController::class, 'sign'])->name('admin.orders.sign');

    // User Management
    Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users.index');
    Route::get('/admin/users/{user}/edit', [AdminUserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/admin/users/{user}', [AdminUserController::class, 'update'])->name('admin.users.update');
    Route::delete('/admin/users/{user}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');

    // Message Management
    Route::get('/admin/messages', [AdminMessageController::class, 'index'])->name('admin.messages.index');
    Route::get('/admin/messages/{user}', [AdminMessageController::class, 'show'])->name('admin.messages.show');
    Route::post('/admin/messages', [AdminMessageController::class, 'store'])->name('admin.messages.store');
    Route::post('/admin/messages/{user}', [AdminMessageController::class, 'send'])->name('admin.messages.send');
    Route::post('/admin/messages/{message}/read', [AdminMessageController::class, 'markAsRead'])->name('admin.messages.read');
    Route::post('/admin/messages/reply', [AdminMessageController::class, 'reply'])->name('admin.messages.reply');

    // Property Inquiries Management
    Route::get('/admin/inquiries', [PropertyInquiryController::class, 'adminIndex'])->name('admin.inquiries.index');
    Route::post('/admin/inquiries/{inquiry}/approve', [PropertyInquiryController::class, 'approve'])->name('admin.inquiries.approve');
    Route::post('/admin/inquiries/{inquiry}/reject', [PropertyInquiryController::class, 'reject'])->name('admin.inquiries.reject');
});

// API Routes with Rate Limiting
Route::middleware(['auth', 'throttle:60,1'])->prefix('api')->group(function () {
    Route::apiResource('properties', PropertyController::class)->names([
        'index' => 'api.properties.index',
        'store' => 'api.properties.store',
        'show' => 'api.properties.show',
        'update' => 'api.properties.update',
        'destroy' => 'api.properties.destroy'
    ]);
    Route::apiResource('orders', OrderController::class)->names([
        'index' => 'api.orders.index',
        'store' => 'api.orders.store',
        'show' => 'api.orders.show',
        'update' => 'api.orders.update',
        'destroy' => 'api.orders.destroy'
    ]);
    Route::apiResource('inquiries', PropertyInquiryController::class)->names([
        'index' => 'api.inquiries.index',
        'store' => 'api.inquiries.store',
        'show' => 'api.inquiries.show',
        'update' => 'api.inquiries.update',
        'destroy' => 'api.inquiries.destroy'
    ]);
});

require __DIR__.'/auth.php';