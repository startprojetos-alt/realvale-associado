<?php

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

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/models', 'DesignsController@listar');
Route::get('/automakers', 'AutomakersController@listar');

Route::group(['middleware' => 'auth:api'], function () {
    Route::group(['middleware' => ['ValidadorSessao']], function() {

    });  
});
