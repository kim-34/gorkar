<?php

use App\Livewire\Auth\Loginuser;
use App\Livewire\Barang\Hargabarang;
use App\Livewire\Gudang\Barangmasuk;
use App\Livewire\Master\Dataadmin;

use App\Livewire\Master\Dataevent;
use App\Livewire\Master\Datagor;
use App\Livewire\Master\Dataklub;
use App\Livewire\Master\Datalapangan;
use App\Livewire\Master\Datambarang;
use App\Livewire\Master\Datamember;
use App\Livewire\Master\Datamenukafe;
use App\Livewire\Transaksi\Transaksibooking;
use App\Livewire\Transaksi\Transbarang;
use App\Livewire\Transaksi\Transkafe;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/login', Loginuser::class)->middleware('guest:admin')->name('login');

Route::middleware('auth:admin')->group(function () {
    Route::get('/', Transaksibooking::class);

    Route::get('/datagor', Datagor::class)->name('datagor');
    Route::get('/datalapangan', Datalapangan::class)->name('datalap');
    Route::get('/databarang', Datambarang::class)->name('databarang');
    Route::get('/dataevent', Dataevent::class)->name('dataevent');
    Route::get('/dataklub', Dataklub::class)->name('dataklub');
    Route::get('/datamember', Datamember::class)->name('datamember');
    Route::get('/dataadmin', Dataadmin::class)->name('dataadmin');
    Route::get('/datakafe', Datamenukafe::class)->name('datakafe');


    Route::get('/transaksibarang', Transbarang::class)->name('transbarang');
    Route::get('/transaksikafe', Transkafe::class)->name('transkafe');
    Route::get('/transaksibooking', Transaksibooking::class)->name('transaksibooking');


    //gudang
    Route::get('/Gudang/barangmasuk', Barangmasuk::class)->name('barangmasuk');

    //barang
    Route::get('/Barang/hargaproduk', Hargabarang::class)->name('jenishargabarang');


    //logout
    Route::post('/logout', function () {
        Auth::guard('admin')->logout();
        session()->invalidate();
        session()->regenerateToken();
        return redirect()->route('/login');
    })->name('logout');
});
