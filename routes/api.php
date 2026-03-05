<?php

use App\Http\Controllers\Api\CMSController;
use App\Http\Controllers\Api\MotorController;
use App\Http\Controllers\Api\TransactionsController;
use App\Http\Controllers\Api\UserController;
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


Route::prefix('motors')->group(function () {
    Route::get('/', [MotorController::class, 'index']);
    Route::get('/{id}', [MotorController::class, 'view']);
    Route::post('/create', [MotorController::class, 'store']);
    Route::put('/update/{id}', [MotorController::class, 'update']);
    Route::delete('/delete/{id}', [MotorController::class, 'delete']);
});

Route::prefix('users')->group(function () {
    Route::get('/', [UserController::class, 'index']);
    Route::get('/{id}', [UserController::class, 'view']);
    Route::post('/create', [UserController::class, 'store']);
    Route::put('/update/{id}', [UserController::class, 'update']);
    Route::delete('/delete/{id}', [UserController::class, 'delete']);
});

Route::prefix('landing_page')->group(function () {
    Route::get('/', [CMSController::class, 'index']);

    Route::get('/section1', [CMSController::class, 'indexSection1']);
    Route::get('/section1/{id}', [CMSController::class, 'viewSection1']);
    Route::put('/section1_edit/{id}', [CMSController::class, 'updateSection1']);

    Route::get('/section2', [CMSController::class, 'indexSection2']);
    Route::get('/section2/{id}', [CMSController::class, 'viewSection2']);
    Route::put('/section2_edit/{id}', [CMSController::class, 'updateSection2']);
});

Route::prefix('footer')->group(function () {
    Route::get('/', [CMSController::class, 'footer']);
    Route::get('/{id}', [CMSController::class, 'footerView']);
    Route::put('/edit/{id}', [CMSController::class, 'editFooter']);
});

Route::prefix('transaction')->group(function () {
    Route::post('/jam-tersedia', [TransactionsController::class, 'jamTersedia']);
    Route::post('/create', [TransactionsController::class, 'store']);
});

Route::post('/login', [UserController::class, 'login']);
Route::middleware('auth:sanctum')->post('/logout', [UserController::class, 'logout']);
