<?php

use App\Http\Controllers\Api\CatalogController;
use App\Http\Controllers\Api\EnquiryController;
use Illuminate\Support\Facades\Route;

Route::get('/business', [CatalogController::class, 'business']);
Route::get('/products', [CatalogController::class, 'products']);
Route::get('/gallery', [CatalogController::class, 'gallery']);
Route::get('/portfolio', [CatalogController::class, 'portfolio']);
Route::post('/enquiries', [EnquiryController::class, 'store']);
