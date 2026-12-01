<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\Http\Middleware\CheckForAnyAbility;

/*
| Include this fragment from the application's API route file. It owns the
| version prefix and applies Sanctum authentication plus per-action abilities.
| Ability names are also listed in docs/coordination/section2.md for Section 6.
*/
Route::prefix('v1')->middleware('auth:sanctum')->group(function (): void {
    Route::get('categories', [CategoryController::class, 'index'])
        ->middleware(CheckForAnyAbility::class.':categories:read')->name('categories.index');
    Route::post('categories', [CategoryController::class, 'store'])
        ->middleware(CheckForAnyAbility::class.':categories:create')->name('categories.store');
    Route::get('categories/{category}', [CategoryController::class, 'show'])
        ->middleware(CheckForAnyAbility::class.':categories:read')->name('categories.show');
    Route::match(['put', 'patch'], 'categories/{category}', [CategoryController::class, 'update'])
        ->middleware(CheckForAnyAbility::class.':categories:update')->name('categories.update');
    Route::delete('categories/{category}', [CategoryController::class, 'destroy'])
        ->middleware(CheckForAnyAbility::class.':categories:delete')->name('categories.destroy');

    Route::get('products', [ProductController::class, 'index'])
        ->middleware(CheckForAnyAbility::class.':products:read')->name('products.index');
    Route::post('products', [ProductController::class, 'store'])
        ->middleware(CheckForAnyAbility::class.':products:create')->name('products.store');
    Route::get('products/{product}', [ProductController::class, 'show'])
        ->middleware(CheckForAnyAbility::class.':products:read')->name('products.show');
    Route::match(['put', 'patch'], 'products/{product}', [ProductController::class, 'update'])
        ->middleware(CheckForAnyAbility::class.':products:update')->name('products.update');
    Route::delete('products/{product}', [ProductController::class, 'destroy'])
        ->middleware(CheckForAnyAbility::class.':products:delete')->name('products.destroy');
});
