<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\RajaOngkirController;

Route::get('/', function () {
    return redirect()->route('beranda');
});


// ======================
// BACKEND
// ======================

Route::get('backend/beranda', [BerandaController::class, 'berandaBackend'])
    ->name('backend.beranda')
    ->middleware('auth');

Route::get('backend/login', [LoginController::class, 'loginBackend'])
    ->name('backend.login');

Route::post('backend/login', [LoginController::class, 'authenticateBackend'])
    ->name('backend.login');

Route::post('backend/logout', [LoginController::class, 'logoutBackend'])
    ->name('backend.logout');

Route::resource('backend/user', UserController::class, ['as' => 'backend'])
    ->middleware('auth');

Route::get('backend/laporan/formuser', [UserController::class, 'formUser'])
    ->name('backend.laporan.formuser')->middleware('auth');

Route::post('backend/laporan/cetakuser', [UserController::class, 'cetakUser'])
    ->name('backend.laporan.cetakuser')->middleware('auth');

Route::resource('backend/kategori', KategoriController::class, ['as' => 'backend'])
    ->middleware('auth');

Route::resource('backend/produk', ProdukController::class, ['as' => 'backend'])
    ->middleware('auth');

Route::get('backend/laporan/formproduk', [ProdukController::class, 'formProduk'])
    ->name('backend.laporan.formproduk')->middleware('auth');

Route::post('backend/laporan/cetakproduk', [ProdukController::class, 'cetakProduk'])
    ->name('backend.laporan.cetakproduk')->middleware('auth');

Route::post('foto-produk/store', [ProdukController::class, 'storeFoto'])
    ->name('backend.foto_produk.store')
    ->middleware('auth');

Route::delete('foto-produk/{id}', [ProdukController::class, 'destroyFoto'])
    ->name('backend.foto_produk.destroy')
    ->middleware('auth');

Route::resource('backend/customer', CustomerController::class, ['as' => 'backend'])
    ->middleware('auth');


// ======================
// FRONTEND
// ======================

Route::get('/beranda', [BerandaController::class, 'index'])->name('beranda');

Route::get('/produk/detail/{id}', [ProdukController::class, 'detail'])
    ->name('produk.detail');

Route::get('/produk/kategori/{id}', [ProdukController::class, 'produkKategori'])
    ->name('produk.kategori');

Route::get('/produk/all', [ProdukController::class, 'produkAll'])
    ->name('produk.all');


// ======================
// CUSTOMER (LOGIN USER)
// ======================

Route::middleware(['is.customer'])->group(function () {

    // AKUN (FIX TANPA ID)
    Route::get('/customer/akun', [CustomerController::class, 'akun'])
        ->name('customer.akun');

    Route::put('/customer/updateakun', [CustomerController::class, 'updateAkun'])
        ->name('customer.updateakun');

    // CART
    Route::post('add-to-cart/{id}', [OrderController::class, 'addToCart'])
        ->name('order.addToCart');

    Route::get('cart', [OrderController::class, 'viewCart'])
        ->name('order.cart');

    Route::post('cart/update/{id}', [OrderController::class, 'updateCart'])
        ->name('order.updateCart');

    Route::post('remove/{id}', [OrderController::class, 'removeFromCart'])
        ->name('order.remove');

    // SHIPPING
    Route::post('select-shipping', [OrderController::class, 'selectShipping'])
        ->name('order.select-shipping');

    Route::post('update-ongkir', [OrderController::class, 'updateOngkir'])
        ->name('order.update-ongkir');

    // PAYMENT
    Route::get('select-payment', [OrderController::class, 'selectPayment'])
        ->name('order.selectpayment');

    Route::get('/order/complete', [OrderController::class, 'complete'])
        ->name('order.complete');

    // HISTORY
    Route::get('history', [OrderController::class, 'orderHistory'])
        ->name('order.history');

    Route::get('order/invoice/{id}', [OrderController::class, 'invoiceFrontend'])
        ->name('order.invoice');
});


// ======================
// RAJA ONGKIR
// ======================

Route::get('/rajaongkir_list1', function () {
    $response = Http::withHeaders([
        'key' => '794a5d197b9cb469ae958ed043ccf921'
    ])->get('https://api.rajaongkir.com/starter/province');

    dd($response->json());
});

Route::get('/rajaongkir_list2', function () {
    $response = Http::withHeaders([
        'key' => '794a5d197b9cb469ae958ed043ccf921'
    ])->get('https://api.rajaongkir.com/starter/province');

    return $response->json();
});

Route::get('/cek-ongkir', function () {
    return view('ongkir');
});

Route::get('/provinces', [RajaOngkirController::class, 'getProvinces']);
Route::get('/cities', [RajaOngkirController::class, 'getCities']);
Route::post('/cost', [RajaOngkirController::class, 'getCost']);


// ======================
// GOOGLE AUTH
// ======================

Route::get('/auth/redirect', [CustomerController::class, 'redirect'])
    ->name('auth.redirect');

Route::get('/auth/google/callback', [CustomerController::class, 'callback'])
    ->name('auth.callback');


// ======================
// LOGOUT
// ======================

Route::post('/logout', [CustomerController::class, 'logout'])
    ->name('customer.logout');