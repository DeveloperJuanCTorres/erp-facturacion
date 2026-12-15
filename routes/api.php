<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\Ecommerce\V1\StatusController;
use App\Http\Controllers\Api\Ecommerce\V1\CategoryController;

/*
|--------------------------------------------------------------------------
| API existente
|--------------------------------------------------------------------------
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {

    return $request->user();

});

/*
|--------------------------------------------------------------------------
| FacTyG Ecommerce API V1
|--------------------------------------------------------------------------
*/

Route::prefix('ecommerce/v1')

    ->middleware('ecommerce.auth')

    ->name('api.ecommerce.v1.')

    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Estado de conexión
        |--------------------------------------------------------------------------
        */

        Route::get('/status', [StatusController::class, 'index'])

            ->middleware('ecommerce.permission:status.read')

            ->name('status');

        /*
        |--------------------------------------------------------------------------
        | Categorías
        |--------------------------------------------------------------------------
        */

        Route::get('/categories', [CategoryController::class, 'index'])

            ->middleware('ecommerce.permission:categories.read')

            ->name('categories');

    });