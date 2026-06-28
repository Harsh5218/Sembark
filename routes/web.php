<?php

use App\Http\Controllers\Web\ClientController;
use App\Http\Controllers\Web\MemberController;
use App\Http\Controllers\Web\SuperAdminController;
use App\Http\Controllers\Web\UserController;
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

Route::get('/', [UserController::class, 'login'])->name('login');
Route::post('user-login', [UserController::class, 'userLogin'])->name('user.login');
Route::get('logout', [UserController::class, 'logout'])->name('user.logout');
Route::get('get-hit-url/{id}', [UserController::class, 'getHitUrl'])->name('get.hit.url');

// ______________________________Super Admin Route_____________________________________________
Route::group(['prefix' => '/super-admin', 'middleware' => ['user-auth']], function () {
    Route::get('dashboard', [SuperAdminController::class, 'dashboard'])->name('super.admin.dashboard');
    Route::get('create-client', [SuperAdminController::class, 'createClient'])->name('create.client');
    Route::get('short-url-listing', [SuperAdminController::class, 'shortUrlListing'])->name('short.url-listing');
    Route::post('save-client', [SuperAdminController::class, 'saveClient'])->name('super.admin.save.client');
    Route::match(['get', 'post'], 'client-listing', [SuperAdminController::class, 'clientListing'])->name('client.listing');
});

// ______________________________Client Admin Route_____________________________________________
Route::group(['prefix' => '/client-admin', 'middleware' => ['client-auth']], function () {
    Route::get('dashboard', [ClientController::class, 'dashboard'])->name('client.admin.dashboard');
    Route::get('create-user', [ClientController::class, 'createUser'])->name('create.user');
    Route::get('short-url', [ClientController::class, 'shortUrl'])->name('short.url');
    Route::post('save-client', [ClientController::class, 'saveClient'])->name('save.client');
    Route::post('save-short-url', [ClientController::class, 'saveShortUrl'])->name('save.short.url');
    Route::match(['get', 'post'], 'url-listing', [ClientController::class, 'shortUrlListingPage'])->name('short.url.listing.page');
    Route::match(['get', 'post'], 'client-listing', [ClientController::class, 'clientListing'])->name('member.listing');
});

// ______________________________Member Route_____________________________________________
Route::group(['prefix' => '/member', 'middleware' => ['member-auth']], function () {
    Route::get('dashboard', [MemberController::class, 'dashboard'])->name('member.admin.dashboard');
    Route::get('create-member-url', [MemberController::class, 'createMemberUrl'])->name('create.member-url');
    Route::post('member-save-short-url', [MemberController::class, 'memberSaveShortUrl'])->name('member.save.short.url');

});
