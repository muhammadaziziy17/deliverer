<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Deliverer;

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
Auth::routes();

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
// do'konlar oynasiga o'tish
Route::get('/markets',function()
{
    return view('markets');
})->name('markets');
// do'konlarni ba'zadan olib chiqish
Route::post('/get-markets',[Deliverer::class, 'get_markets'])->name('get_markets');
// do'konni bazaga saqlash
Route::post('/save-market',[Deliverer::class, 'save_market'])->name('save_market');
// do'konni o'chirish routi
Route::post('/delete-market',[Deliverer::class, 'delete_market'])->name('delete_market');
// do'konni nomini tekshirish
Route::post('/check-market-name',[Deliverer::class, 'check_market_name']);
// do'kon telefon raqamini tekshirish
Route::post('/check-market-number',[Deliverer::class, 'check_market_number']);   
// mahsulotlar oynasi
Route::get('/products',function ()
{
    return view('products');
})->name('products'); 
// mahsulotlarni olib chiqish routi
Route::post('/get-products',[Deliverer::class, 'get_products'])->name('get_products');
// mahsulotni nomini band yoki bo'shligini tekshirish
Route::post('/check-product-name',[Deliverer::class, 'check_product_name']);
// mahsulot turini tekshirish
Route::post('/check-product-type',[Deliverer::class, 'check_product_type']);
// mahsulotni saqlash 
Route::post('/save-product',[Deliverer::class, 'save_product'])->name('save_product');
// mahsulotni o'chirish
Route::post('/delete-product',[Deliverer::class, 'delete_product'])->name('delete_product');
// mahsulotni o'zgartirish oynasi
Route::post('/update-product-form',[Deliverer::class, 'update_product_form'])->name('update_product_form');
// mahsulotni o'zgartirish
Route::post('/update-product',[Deliverer::class, 'update_product'])->name('update_product');
// yetkazish bo'limi asosiy oynasi
Route::get('/deliveries',[Deliverer::class, 'deliveries'])->name('deliveries');
// yetkazmani saqlash
Route::post('/save-delivery',[Deliverer::class, 'save_delivery'])->name('save_delivery');
// yetkazmalar home page
Route::get('/deliveries-home',[Deliverer::class, 'deliveriesHome'])->name('deliveriesHome');
// qarzli yetkazmani qarzini to'lash
Route::post('/pay-delivery',[Deliverer::class, 'pay_delivery'])->name('pay_delivery');
// yetkazmani o'chirish
Route::post('/delete-delvery',[Deliverer::class, 'delete_delivery'])->name('delete_delivery');
// monitoring oynasiga o'tish
Route::get('/monitoring',[Deliverer::class, 'monitoring'])->name('monitoring');
// monitoring oynasida oy bo'yicha datani olib chiqish
Route::post('/monitoring-month',[Deliverer::class, 'monitoring_month'])->name('monitoring_month');