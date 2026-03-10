<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/adduser', 'App\Http\Controllers\usercontroler@adduser');

Route::post('/addArtical', 'App\Http\Controllers\articalController@addArtical')->middleware("auth:sanctum");


Route::get('/getAllArtical', 'App\Http\Controllers\articalController@getAllArtical');

Route::get('/getArtical/{id}', 'App\Http\Controllers\articalController@getArticalById')->middleware("auth:sanctum");//authorization to verifier user if register and hav a token 

Route::delete('/deleteArtical/{id}', 'App\Http\Controllers\articalController@deleteArticalById')->middleware("auth:sanctum");


Route::put('/updateArtical/{id}', 'App\Http\Controllers\articalController@updateArticalById')->middleware("auth:sanctum");

Route::post('/register', 'App\Http\Controllers\authController@register');

Route::get('/login', 'App\Http\Controllers\authController@login');


