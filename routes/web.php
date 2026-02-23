<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\ElectricalController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\SinglePostController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\FireProtectionController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ContactController;


// Home route
Route::get('/', function () {
    return redirect()->route('posts.index');
})->name('home');


// Public Routes (No Authentication Required)
Route::get('/blog', [PostController::class, 'index'])->name('posts.index');
Route::get('/blog/{post:slug}', SinglePostController::class)->name('posts.show');

// Static Pages
Route::view('/about', 'about')->name('about');

// Breeze Dashboard (optional - you can remove if not needed)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes - ONLY ONE GROUP NEEDED
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Posts Management - MUST use AdminPostController alias
    Route::resource('posts', AdminPostController::class);

    // Services Management (placeholder)
    Route::get('/services', function () {
        return view('admin.services.index');
    })->name('services.index');

    // Products Management (placeholder)
    Route::get('/products', function () {
        return view('admin.products.index');
    })->name('products.index');

    // Team Management (placeholder)
    Route::get('/team', function () {
        return view('admin.team.index');
    })->name('team.index');

    // Settings (placeholder)
    Route::get('/settings', function () {
        return view('admin.settings');
    })->name('settings');
});


Route::get('/product/index', [ProductController::class, 'index'])->name('product.index');

Route::get('/fire-pro/index',[FireProtectionController::class, 'index'])->name('fire-pro.index');

Route::get('/electrical/index', [ElectricalController::class, 'index' ])->name('electrical.index');
Route::get('/electrical/product', [ElectricalController::class, 'product' ])->name('electrical.product');

Route::get('/material/index', [MaterialController::class, 'index' ])->name('material.index');

Route::post('/contact-send', [ContactController::class, 'send'])->name('contact.send');

Route::get('/project/index', [ProjectController::class, 'index'])-> name('project.index');


// Add to quote route
Route::post('/add-to-quote', function(Request $request) {
    // Implement your quote/session logic here
    session()->push('quote.items', $request->product_id);

    return response()->json(['success' => true]);
})->middleware('web');

require __DIR__.'/auth.php';
