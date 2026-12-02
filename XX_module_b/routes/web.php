<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyController;
use App\Http\Middleware\AdminAuth;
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

Route::get('/', function () {
    return view('welcome');
});


    
Route::prefix('XX_module_b')->group(function () {
    Route::get('/products.json', [ProductController::class, 'getProductsJson']);
    Route::get('/products/{gtin}.json', [ProductController::class, 'getProductByGtin']);
    Route::get('/login', function () {
        return view('login');
    });


    Route::get('/validation', [ProductController::class, 'showValidation']);
    Route::post('/validation', [ProductController::class, 'verifyBulkGtins']);
    Route::get('/01/{gtin}', [ProductController::class, 'showPublicProduct']);
    Route::get('/product_page', [ProductController::class, 'showProductPage']);

    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware([AdminAuth::class])->group(function () {
        Route::get('/management', function () {
            return view('admin_select');
        });
        Route::get('/companies', [CompanyController::class, 'showDataTable']);
        Route::get('/companies/deactivated', [CompanyController::class, 'showDeactivated']);
        Route::get('/companies/new', [CompanyController::class, 'createCompanyForm']);
        Route::post('/companies/new', [CompanyController::class, 'insertCompany']);
        Route::get('/companies/update/{id}', [CompanyController::class, 'showUpdateCompany']);
        Route::put('/companies/update/{id}', [CompanyController::class, 'updateCompany']);
        Route::post('/companies/{id}/deactivate', [CompanyController::class, 'deactivateCompany']);
        Route::post('/companies/{id}/activate', [CompanyController::class, 'activateCompany']);
        Route::get('/companies/{id}', [CompanyController::class, 'showCompany']);

        Route::get('/products', [ProductController::class, 'showProductsTable']);
        Route::get('/products/new', [ProductController::class, 'createProductForm']);
        Route::post('/products/new', [ProductController::class, 'insertProduct']);
        Route::get('/products/delete/{id}', [ProductController::class, 'deleteProduct']);
        Route::get('/products/{gtin}', [ProductController::class, 'showProduct']);
        Route::put('/products/{gtin}', [ProductController::class, 'updateProduct']);
        Route::post('/products/{gtin}/toggle-hidden', [ProductController::class, 'toggleHidden']);
    });
});
