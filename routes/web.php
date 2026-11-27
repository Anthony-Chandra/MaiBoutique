<?php

use App\Http\Controllers\AddClothesController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ClothesDetailController;
use App\Http\Controllers\DetailController;
use App\Http\Controllers\EditPasswordController;
use App\Http\Controllers\EditProfileController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SignInController;
use App\Http\Controllers\SignUpController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect()->to("/welcome");
});
// Route::get('/login', function () {
//     return redirect()->to("/signin");
// });
Route::get('/welcome', [WelcomeController::class, 'index']);
Route::get('/signup', [SignUpController::class, 'index'])->middleware('guest');
Route::get('/signin', [SignInController::class, 'index'])->middleware('guest');
Route::post('/register', [SignUpController::class, 'register'])->middleware('guest');
Route::post('/login', [SignInController::class, 'login'])->middleware('guest');
Route::get('/home', [HomeController::class, 'index'])->middleware(['auth', 'role']);
Route::post('/logout', [HomeController::class, 'logout'])->middleware(['auth', 'role']);
Route::get('/clothes/{item_id}', [ClothesDetailController::class, 'index'])->middleware(['auth', 'role']);
Route::post('/clothes/addCart', [ClothesDetailController::class, 'addCart'])->middleware(['auth', 'role', 'member']);
Route::get('/cart', [CartController::class, 'index'])->middleware(['auth', 'role', 'member']);
Route::get('/detailCart/{item_id}', [CartController::class, 'detailCart'])->middleware(['auth', 'role', 'member']);
Route::post('/detailCart/updateCart', [CartController::class, 'updateCart'])->middleware(['auth', 'role', 'member']);
Route::get('/cart/deleteCart/{carts_id}', [CartController::class, 'deleteCart'])->middleware(['auth', 'role', 'member']);
Route::post('/cart/checkOut', [CartController::class, 'checkOut'])->middleware(['auth', 'role', 'member']);
Route::get('/history', [HistoryController::class, 'index'])->middleware(['auth', 'role', 'member']);
Route::post('/clothes/deleteClothes', [ClothesDetailController::class, 'deleteClothes'])->middleware(['auth', 'role', 'admin']);
Route::get('/addClothes', [AddClothesController::class, 'index'])->middleware(['auth', 'role', 'admin']);
Route::post('/addClothes/add', [AddClothesController::class, 'add'])->middleware(['auth', 'role', 'admin']);
Route::get('/search', [SearchController::class, 'index'])->middleware(['auth', 'role']);
Route::post('/search/value', [SearchController::class, 'value'])->middleware(['auth', 'role']);
Route::get('/profile', [ProfileController::class, 'index'])->middleware(['auth', 'role']);
Route::get('/editProfile', [EditProfileController::class, 'index'])->middleware(['auth', 'role', 'member']);
Route::post('/editProfile/update', [EditProfileController::class, 'update'])->middleware(['auth', 'role', 'member']);
Route::get('/editPassword', [EditPasswordController::class, 'index'])->middleware(['auth', 'role']);
Route::post('/editPassword/update', [EditPasswordController::class, 'update'])->middleware(['auth', 'role']);
