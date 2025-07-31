<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\InvoiceItemController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StaffController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\PositionController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/branch', [BranchController::class, 'lists']);
Route::post('/branch', [BranchController::class, 'create']);
Route::put('/branch', [BranchController::class, 'update']);
Route::delete('/branch', [BranchController::class, 'delete']);

Route::get('/position', [PositionController::class, 'lists']);
Route::post('/position', [PositionController::class, 'create']);
Route::put('/position', [PositionController::class, 'update']);
Route::delete('/position', [PositionController::class, 'delete']);

Route::get('/staff', [StaffController::class, 'lists']);
Route::post('/staff', [StaffController::class, 'create']);
Route::put('/staff', [StaffController::class, 'update']);
Route::delete('/staff', [StaffController::class, 'delete']);

Route::get('/category', [CategoryController::class, 'lists']);
Route::post('/category', [CategoryController::class, 'create']);
Route::put('/category', [CategoryController::class, 'update']);
Route::delete('/category', [CategoryController::class, 'delete']);

Route::get('/product', [ProductController::class, 'lists']);
Route::post('/product', [ProductController::class, 'create']);
Route::put('/product', [ProductController::class, 'update']);
Route::delete('/product', [ProductController::class, 'delete']);

Route::get('/invoice', [InvoiceController::class, 'lists']);
Route::post('/invoice', [InvoiceController::class, 'create']);
Route::put('/invoice', [InvoiceController::class, 'update']);
Route::delete('/invoice', [InvoiceController::class, 'delete']);

Route::get('/invoice-items', [InvoiceItemController::class, 'lists']);
Route::post('/invoice-items', [InvoiceItemController::class, 'create']);
Route::put('/invoice-items', [InvoiceItemController::class, 'update']);
Route::delete('/invoice-items', [InvoiceItemController::class, 'delete']);





include 'admin/users.php';
include 'admin/branch.php';
