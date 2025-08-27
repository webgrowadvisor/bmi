<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Artisan;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\HomeController;

use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;

use App\Http\Controllers\UserReportController;
use App\Http\Controllers\WebController;


// login start 
Route::get('/admin', function () { return view('admin.ad.login'); })->name('admin.login');
Route::post('/admin/check', [AuthController::class, 'admin_check'])->name('admin.check');
// login end 

// singup route start 
Route::get('/admin/singup', function () {  return view('admin.ad.reg1'); });
Route::post('/admin/register', [AuthController::class, 'admin_register'])->name('admin.register');
Route::get('/admin/logout', [AuthController::class, 'admin_logout'])->name('admin.logout');
// end singup route 


// admin Routes
Route::middleware(['auth:web'])->prefix('admin')->group(function () {
    
    Route::get('/dashboard', [HomeController::class, 'index'])->name('admin.dashboard');

    Route::get('/heading', [HomeController::class, 'adminIndex'])->name('heading');    
    Route::PUT('/heading/{projectContent}/update', [HomeController::class, 'updateHeadingAndContent'])->name('heading_update');

    Route::get('category', [CategoryController::class, 'index'])->name('ad.category.index');
    Route::get('category/create', [CategoryController::class, 'create'])->name('ad.category.create');
    Route::post('category', [CategoryController::class, 'store'])->name('ad.category.store');
    Route::delete('category/{id}', [CategoryController::class, 'destroy'])->name('ad.category.destroy');
    Route::get('category/{id}/edit', [CategoryController::class, 'edit'])->name('ad.category.edit');
    Route::put('category/{id}', [CategoryController::class, 'update'])->name('ad.category.update');
    Route::post('category/{id}/update-status', [CategoryController::class, 'Status']);
    
    Route::get('product', [HomeController::class, 'blog'])->name('ad.product.index');
    Route::get('product/create', [HomeController::class, 'create'])->name('ad.product.create');
    Route::post('product', [HomeController::class, 'store'])->name('ad.product.store');
    Route::get('product/{id}/edit', [HomeController::class, 'edit'])->name('ad.product.edit');
    Route::put('product/{id}', [HomeController::class, 'update'])->name('ad.product.update');
    Route::delete('product/{id}', [HomeController::class, 'destroy'])->name('ad.product.destroy');

    Route::get('/user-reports', [UserReportController::class, 'index'])->name('ad.user-reports.index');
    Route::get('/user-reports/export', [UserReportController::class, 'export'])->name('ad.user-reports.export');

});



Route::get('/', [WebController::class, 'index'])->name('home');

Route::get('/step-1', [WebController::class, 'step1'])->name('step1');
Route::post('/step-1', [WebController::class, 'step1Submit'])->name('nextstep1');

Route::get('/step-2', [WebController::class, 'step2'])->name('step2');
Route::post('/step-2', [WebController::class, 'step2Submit'])->name('nextstep2');

Route::get('/step-3', [WebController::class, 'step3'])->name('step3');
Route::post('/step-3', [WebController::class, 'step3Submit'])->name('nextstep3');

Route::get('/step-4', [WebController::class, 'step4'])->name('step4');
Route::post('/step-4', [WebController::class, 'step4Submit'])->name('nextstep4');

Route::get('/step-5', [WebController::class, 'step5'])->name('step5');
Route::post('/step-5', [WebController::class, 'step5Submit'])->name('nextstep5');

Route::get('/step-6', [WebController::class, 'step6'])->name('step6');
Route::post('/step-6', [WebController::class, 'step6Submit'])->name('nextstep6');

Route::get('/wstep-2', [WebController::class, 'wstep2'])->name('wstep2');
Route::get('/wstep-3', [WebController::class, 'wstep3'])->name('wstep3');
Route::get('/wstep-4', [WebController::class, 'wstep4'])->name('wstep4');
Route::get('/wstep-5', [WebController::class, 'wstep5'])->name('wstep5');
Route::get('/wstep-6', [WebController::class, 'wstep6'])->name('wstep6');

Route::get('/report', [WebController::class, 'report'])->name('report');
Route::get('/wreport', [WebController::class, 'wreport'])->name('wreport');

Route::get('/finalreport/{unique_token?}', [WebController::class, 'finalreport'])->name('finalreport');


Route::get('/optimize', function () {

    // Clear all cache
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    Artisan::call('config:clear');
    Artisan::call('view:clear');
    Artisan::call('optimize:clear');

    // Rebuild config and routes
    Artisan::call('config:cache');
    Artisan::call('route:cache');
    Artisan::call('view:cache');

    
    return 'All caches cleared and storage linked successfully!';
    // return redirect()->route('home')->with($notification);
});