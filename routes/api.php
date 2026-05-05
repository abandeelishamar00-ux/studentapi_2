<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

// API Resource Route for Students
Route::apiResource('students', StudentController::class);