<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenteriController;

Route::resource('menteri', MenteriController::class);