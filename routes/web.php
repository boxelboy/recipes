<?php

use App\Http\Controllers\RecipeController;
use Illuminate\Support\Facades\Route;

//Route::inertia('/', 'Welcome')->name('home');

Route::resource('recipes', RecipeController::class);

require __DIR__.'/settings.php';
