<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\LanguageController;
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
//public Route
Route::post('/register', [AuthController::class,'register'])->middleware('tow_factor');
Route::post('/login', [AuthController::class,'login']);
Route::get('/index',[BrandController::class,'index']);
Route::get('/show/{id}',[BrandController::class,'show']);
Route::post('/store',[BrandController::class,'store']);
Route::post('/update/{id}',[BrandController::class,'Brand_update']);
Route::post('/delete/{id}',[BrandController::class,'destroy']);
Route::post('/change-language', [LanguageController::class, 'changeLanguage']);
Route::get('/welcome', [LanguageController::class, 'welcomeMessage']);

//protected Route
Route::group(['middleware'=>['auth:sanctum']],function (){
    Route::post('/logout', [AuthController::class,'logout']);

});


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
