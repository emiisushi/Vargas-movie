<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReviewController; // <-- Import the controller

// Set the home page to redirect to the 'create' form
Route::redirect('/', '/reviews/create');

// This one line creates all 7 CRUD routes
Route::resource('reviews', ReviewController::class);