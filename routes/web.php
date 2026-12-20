<?php

use App\Http\Controllers\Admin\RecipeController as AdminRecipeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\RecipeController;
use Illuminate\Support\Facades\Route;

// Route::inertia('/', 'Welcome')->name('home');

// Registered before the resource so /recipes/menu isn't swallowed by /recipes/{recipe}.
Route::get('recipes/menu', [MenuController::class, 'index'])->name('recipes.menu');
Route::post('recipes/menu', [MenuController::class, 'store'])->name('recipes.menu.store');
Route::post('recipes/menu/shopping', [MenuController::class, 'writeShopping'])->name('recipes.menu.shopping');

Route::resource('recipes', RecipeController::class)->only(['index', 'show']);

// The admin area is development-only; these routes do not exist in production.
if (app()->environment(['local', 'testing'])) {
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('recipes', AdminRecipeController::class);
    });
}

require __DIR__.'/settings.php';
