<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::get('/models', 'DesignsController@cotar');
Route::get('/automakers', 'AutomakersController@listar');
Route::get('/designs', 'DesignsController@listar');

Route::get('/plans', 'PlansController@listar');

Route::get('/cities', 'CitiesController@listar');
Route::get('/cities/{id}', 'CitiesController@visualizar');

Route::get('/states', 'StatesController@listar');
Route::get('/states/{id}', 'StatesController@visualizar');

Route::get('/tables', 'TablesController@listar');

Route::get('/surveys', 'SurveysController@listar');

Route::get('/addresses/{id}', 'AddressesController@visualizar');

Route::get('/address-cep', 'AddressesController@addressCep');
Route::get('/get-document', 'DocumentsController@getBaseDoc');

Route::post('/prices', 'PricesController@cadastrar');
Route::patch('/prices/{id}', 'PricesController@editar');
Route::get('/prices/{id}', 'PricesController@visualizar');

Route::post('token', 'UsersController@authenticate');
Route::post('users/password-recover', 'UsersController@passwordRecover');
Route::post('users/change-password', 'UsersController@changePassword');
Route::get('/users',"UsersController@listar");
// http://127.0.0.1/realvale_api/public/api/prices

// Route::post('/audio-save',function()
// {
//     $destinationPath = 'audios/';

//     $newImageName='MyImage.wav';

//     Input::file('file')->move($destinationPath,$newImageName);
// });
Route::post('/audio-save', 'AudioSaveControllerApp@cadastrar');
// Route::get('/audio-save', 'AudioSaveControllerApp@listar');
// Route::get('/audio-save/{id}', 'AudioSaveControllerApp@visualizar');
// Route::patch('/audio-save/{id}', 'AudioSaveControllerApp@editar');
// Route::delete('/audio-save/{id}', 'AudioSaveControllerApp@excluir');
Route::post('/documents/issue', 'DocumentsControllerApp@geraDocumento');

Route::group(['middleware' => 'auth:api'], function () {
    Route::group(['middleware' => ['ValidadorSessaoApp']], function() {
        Route::get('/users',"UsersController@listar");
        Route::patch('/users/{id}',"UsersController@editar");
        Route::post('/users/verify-password',"UsersController@verificaSenha");
        Route::post('/users/atualize-password',"UsersController@atualizaSenha");
        
        Route::get('/products',"ProductsController@listar");

        Route::get('/events',"EventsController@listar");

        Route::get('/reference-audios',"ReferencesAudiosController@listar");
        
        Route::get('/reference-images',"ReferenceImageController@listar");

        Route::get('/vehicles',"VehiclesController@listar");
        Route::get('/vehicles/{id}',"VehiclesController@visualizar");

        Route::get('/tickets',"TicketController@listar");
        Route::get('/tickets/{id}',"TicketController@visualizar");
        Route::get('/tickets/pdf-view/{id}',"TicketController@visualizarBoleto");

        Route::post('plans/atualize-plan/{id}',"PlansController@atualizarPlano");

        Route::post('/claims',"ClaimsController@cadastrar");
        
    });
    Route::group(['middleware' => ['ValidadorSessaoWeb']], function() {
    });

});
// App do Associado (/api/app/*)
require __DIR__ . "/app_associado.php";
