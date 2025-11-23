<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MembershipController;
use App\Http\Controllers\Api\FacilityController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\TournamentController;
use App\Http\Controllers\Api\TrainerController;
use App\Http\Controllers\Api\TrainingSessionController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\GalleryItemController;
use App\Http\Controllers\Api\PageController;
use App\Http\Controllers\Api\ProductCategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\SettingController;

// Public routes
Route::prefix('v1')->group(function () {
    
    // Memberships
    Route::get('/memberships', [MembershipController::class, 'index']);
    Route::get('/memberships/{membership}', [MembershipController::class, 'show']);
    
    // Facilities
    Route::get('/facilities', [FacilityController::class, 'index']);
    Route::get('/facilities/{facility}', [FacilityController::class, 'show']);
    
    // Events
    Route::get('/events', [EventController::class, 'index']);
    Route::get('/events/{event}', [EventController::class, 'show']);
    
    // Tournaments
    Route::get('/tournaments', [TournamentController::class, 'index']);
    Route::get('/tournaments/{tournament}', [TournamentController::class, 'show']);
    
    // Trainers
    Route::get('/trainers', [TrainerController::class, 'index']);
    Route::get('/trainers/{trainer}', [TrainerController::class, 'show']);
    
    // Training Sessions
    Route::get('/training-sessions', [TrainingSessionController::class, 'index']);
    Route::get('/training-sessions/{trainingSession}', [TrainingSessionController::class, 'show']);
    
    // Posts (published only)
    Route::get('/posts', [PostController::class, 'index']);
    Route::get('/posts/{post}', [PostController::class, 'show']);
    
    // Gallery
    Route::get('/gallery', [GalleryItemController::class, 'index']);
    Route::get('/gallery/{galleryItem}', [GalleryItemController::class, 'show']);
    
    // Pages
    Route::get('/pages', [PageController::class, 'index']);
    Route::get('/pages/{slugOrId}', [PageController::class, 'show']);
    
    // Product Categories
    Route::get('/product-categories', [ProductCategoryController::class, 'index']);
    Route::get('/product-categories/{productCategory}', [ProductCategoryController::class, 'show']);
    
    // Products
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{product}', [ProductController::class, 'show']);
    
    // Settings (public view)
    Route::get('/settings', [SettingController::class, 'index']);
    Route::get('/settings/{keyOrId}', [SettingController::class, 'show']);
});

// Protected routes (require authentication)
Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    
    // User info
    Route::get('/user', function (Request $request) {
        return response()->json([
            'success' => true,
            'data' => $request->user()->load('membership')
        ]);
    });
    
    // Bookings (authenticated users)
    Route::apiResource('bookings', BookingController::class);
    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel']);
    
    // Orders (authenticated users)
    Route::apiResource('orders', OrderController::class);
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel']);
    
    // Transactions (authenticated users - view only)
    Route::get('/transactions', [TransactionController::class, 'index']);
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show']);
});

// Admin routes (require authentication and admin role)
// Note: You'll need to add middleware for admin check
Route::prefix('v1/admin')->middleware(['auth:sanctum'])->group(function () {
    
    // Memberships management
    Route::post('/memberships', [MembershipController::class, 'store']);
    Route::put('/memberships/{membership}', [MembershipController::class, 'update']);
    Route::delete('/memberships/{membership}', [MembershipController::class, 'destroy']);
    
    // Facilities management
    Route::post('/facilities', [FacilityController::class, 'store']);
    Route::put('/facilities/{facility}', [FacilityController::class, 'update']);
    Route::delete('/facilities/{facility}', [FacilityController::class, 'destroy']);
    
    // Events management
    Route::post('/events', [EventController::class, 'store']);
    Route::put('/events/{event}', [EventController::class, 'update']);
    Route::delete('/events/{event}', [EventController::class, 'destroy']);
    
    // Tournaments management
    Route::post('/tournaments', [TournamentController::class, 'store']);
    Route::put('/tournaments/{tournament}', [TournamentController::class, 'update']);
    Route::delete('/tournaments/{tournament}', [TournamentController::class, 'destroy']);
    
    // Trainers management
    Route::post('/trainers', [TrainerController::class, 'store']);
    Route::put('/trainers/{trainer}', [TrainerController::class, 'update']);
    Route::delete('/trainers/{trainer}', [TrainerController::class, 'destroy']);
    
    // Training Sessions management
    Route::post('/training-sessions', [TrainingSessionController::class, 'store']);
    Route::put('/training-sessions/{trainingSession}', [TrainingSessionController::class, 'update']);
    Route::delete('/training-sessions/{trainingSession}', [TrainingSessionController::class, 'destroy']);
    
    // Bookings management (admin)
    Route::get('/bookings', [BookingController::class, 'index']);
    Route::get('/bookings/{booking}', [BookingController::class, 'show']);
    Route::post('/bookings', [BookingController::class, 'store']);
    Route::put('/bookings/{booking}', [BookingController::class, 'update']);
    Route::delete('/bookings/{booking}', [BookingController::class, 'destroy']);
    
    // Posts management
    Route::post('/posts', [PostController::class, 'store']);
    Route::put('/posts/{post}', [PostController::class, 'update']);
    Route::delete('/posts/{post}', [PostController::class, 'destroy']);
    Route::post('/posts/{post}/publish', [PostController::class, 'publish']);
    
    // Gallery management
    Route::post('/gallery', [GalleryItemController::class, 'store']);
    Route::put('/gallery/{galleryItem}', [GalleryItemController::class, 'update']);
    Route::delete('/gallery/{galleryItem}', [GalleryItemController::class, 'destroy']);
    
    // Pages management
    Route::post('/pages', [PageController::class, 'store']);
    Route::put('/pages/{page}', [PageController::class, 'update']);
    Route::delete('/pages/{page}', [PageController::class, 'destroy']);
    
    // Product Categories management
    Route::post('/product-categories', [ProductCategoryController::class, 'store']);
    Route::put('/product-categories/{productCategory}', [ProductCategoryController::class, 'update']);
    Route::delete('/product-categories/{productCategory}', [ProductCategoryController::class, 'destroy']);
    
    // Products management
    Route::post('/products', [ProductController::class, 'store']);
    Route::put('/products/{product}', [ProductController::class, 'update']);
    Route::delete('/products/{product}', [ProductController::class, 'destroy']);
    
    // Orders management (admin)
    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{order}', [OrderController::class, 'show']);
    Route::put('/orders/{order}', [OrderController::class, 'update']);
    Route::delete('/orders/{order}', [OrderController::class, 'destroy']);
    
    // Transactions management
    Route::post('/transactions', [TransactionController::class, 'store']);
    Route::put('/transactions/{transaction}', [TransactionController::class, 'update']);
    Route::delete('/transactions/{transaction}', [TransactionController::class, 'destroy']);
    
    // Settings management
    Route::post('/settings', [SettingController::class, 'store']);
    Route::put('/settings/{setting}', [SettingController::class, 'update']);
    Route::delete('/settings/{setting}', [SettingController::class, 'destroy']);
    Route::post('/settings/batch', [SettingController::class, 'updateBatch']);
});
