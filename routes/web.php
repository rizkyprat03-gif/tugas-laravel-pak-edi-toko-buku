<?php

use Illuminate\Support\Facades\Route;
//use App\Http\Controllers\HaloController;
//use App\Http\Controllers\halocontroller as ControllersHalocontroller;
use App\Http\Controllers\BookController;

Route::get('/', function () {
    return "halo kawan";
});


Route::get('/selamat datang', function(){
    return view('welcome');
});

//Route::get('/halo',[ControllersHalocontroller::class,'index']);

//route index untuk halaman utama
Route::get('/buku',fn()=>route('books.index'));

//testing alerts component
Route::get('/test-alerts', fn() => view('test-alerts'));

//resource route - menghasilkan 7 routes sekaligus
Route::resource('books', BookController::class);