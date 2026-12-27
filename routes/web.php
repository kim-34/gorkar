<?php

use App\Livewire\Login;
use App\Livewire\Master\Dataadmin;
use App\Livewire\Master\Databarang;
use App\Livewire\Master\Dataevent;
use App\Livewire\Master\Datagor;
use App\Livewire\Master\Dataklub;
use App\Livewire\Master\Datalapangan;
use App\Livewire\Master\Datamember;
use App\Livewire\Master\Datamenukafe;
use App\Livewire\Transaksi\Transaksibooking;
use App\Livewire\Transaksi\Transbarang;
use App\Livewire\Transaksi\Transkafe;
use App\Livewire\UserManagement;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/users', UserManagement::class)->name('users');

Route::get('/datagor', Datagor::class)->name('datagor');
Route::get('/datalapangan', Datalapangan::class)->name('datalap');
Route::get('/databarang', Databarang::class)->name('databarang');
Route::get('/dataevent', Dataevent::class)->name('dataevent');
Route::get('/dataklub', Dataklub::class)->name('dataklub');
Route::get('/datamember', Datamember::class)->name('datamember');
Route::get('/dataadmin', Dataadmin::class)->name('dataadmin');
Route::get('/datakafe', Datamenukafe::class)->name('datakafe');


Route::get('/transaksibarang', Transbarang::class)->name('transbarang');
Route::get('/transaksikafe', Transkafe::class)->name('orders');

Route::view('/login', 'livewire.login')->name('login');
