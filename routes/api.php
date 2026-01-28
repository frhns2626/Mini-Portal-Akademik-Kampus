<?php

use App\Http\Controllers\Api\ApiCourseController;
use Illuminate\Support\Facades\Route;

Route::get('/courses/search', [ApiCourseController::class, 'search']);
