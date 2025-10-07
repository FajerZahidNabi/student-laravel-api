<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentApiController;

// Test route to verify the file is loaded
Route::get('/__test_api', function(){ return response()->json(['ok'=>true,'msg'=>'api loaded']); });

// Your API routes
Route::post('/register', [StudentApiController::class, 'register']);
Route::post('/login', [StudentApiController::class, 'login']);
Route::post('/student.add', [StudentApiController::class, 'addStudent']);
Route::post('/student.update', [StudentApiController::class, 'updateStudent']);
Route::post('/student.delete', [StudentApiController::class, 'deleteStudent']);
Route::get('/student.list', [StudentApiController::class, 'listStudents']);
