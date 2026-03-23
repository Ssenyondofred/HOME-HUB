<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PropertyTypeController;
use App\Http\Controllers\AmenityController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\ClientAppController;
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

function setActive($route)
{
    if (is_array($route)) {
        foreach ($route as $r) {
            if (Request::is('admin/' . $r . '*')) {
                return 'cleanLink';
            }
        }
        return '';
    }

    return Request::is('admin/' . $route . '*') ? 'cleanLink' : '';
}


Route::get('/', [
    'middleware' => 'auth',
    'uses'       => 'HomeController@index'
]);

Auth::routes([
    'register' => false
]);


Route::group(['middleware' => ['auth']], function () {

     Route::get('/',  [ClientAppController::class, 'index'])->name('app.index');
     Route::get('/property/{hash}', [ClientAppController::class, 'show'])
    ->name('app.property.show');

    Route::get('/admin/home', [HomeController::class, 'index'])->name('home');
    Route::get('/admin', [HomeController::class, 'index'])->name('home2');
    

  
    Route::resource('/admin/roles', RoleController::class)->except(['store']);
    Route::post('/admin/roles', [RoleController::class, 'store'])->name('roles.store');

    Route::resource('/admin/amenities', AmenityController::class);
    Route::resource('/admin/properties', PropertyController::class);
     Route::post('/admin/properties/{property}/toggle', [PropertyController::class, 'toggleActive'])
    ->name('property.toggle-status');


    Route::resource('/admin/users', UserController::class)->except(['show']);
    Route::get('users/{user}',        [UserController::class, 'show'])->name('users.show');
    Route::post('users/{user}/toggle', [UserController::class, 'toggleActive'])->name('users.toggle-active');
    Route::post('users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
    Route::post('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])
    ->name('users.toggle-status');

    Route::resource('/admin/property-types', PropertyTypeController::class)
    ->names('property-types');



    Route::get('logout', function ()
    {
        auth()->logout();
        Session()->flush();
        return Redirect::to('/');
    })->name('logout');

    
});

