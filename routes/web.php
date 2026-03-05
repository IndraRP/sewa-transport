<?php

use App\Http\Controllers\Api\CMSController;
use App\Http\Controllers\Api\MotorController;
use App\Livewire\Footer;
use App\Livewire\Navbar;
use App\Livewire\User\DetailMotor;
use App\Livewire\User\LandingPage;
use App\Livewire\User\Login;
use App\Livewire\User\Motor;
use App\Livewire\User\MotorList;
use App\Livewire\User\Transaksi;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/Login', Login::class)->name('login');

Route::get('/', LandingPage::class)->name('landingpage');
Route::get('/DetailMotor/{id}', DetailMotor::class)->name('DetailMotor');
Route::get('/Motor', MotorList::class)->name('motor');
Route::get('/Transaksi/{id}', Transaksi::class)->name('Transaksi');

Route::get('/footer', Footer::class)->name('footer');
Route::get('/navbar', Navbar::class)->name('navbar');
