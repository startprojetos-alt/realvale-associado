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

// Route::post('token', 'UsersControllerApp@authenticate');
// Route::get('/users',"UsersControllerApp@listar");
Route::post('token', 'UsersControllerApp@authenticate');
Route::get('/users',"UsersControllerApp@listar");
Route::get('/documents/issue', 'DocumentsControllerApp@pegaDocumento');

Route::group(['middleware' => 'auth:app'], function () {
    Route::group(['middleware' => ['ValidadorSessaoWeb']], function() {
        Route::get('/users',"UsersControllerApp@listar");
        Route::post('/users',"UsersControllerApp@cadastrar");
        Route::get('/users/{id}',"UsersControllerApp@visualizar");
        Route::patch('/users/{id}', 'UsersControllerApp@editar');
        Route::post('/users/change-page', 'UsersControllerApp@changePage');
        Route::post('/users/change-password', 'UsersControllerApp@changePassword');
        Route::post('/users/change-user-password', 'UsersControllerApp@changeUserPassword');
        Route::delete('/users/{id}', 'UsersControllerApp@excluir');
        Route::post('/users/relatorio-associado', 'UsersControllerApp@relatorioAssociado');
        
        Route::get('/tables', 'TablesControllerApp@listar');
        Route::get('/tables/{id}', 'TablesControllerApp@visualizar');
        
        Route::get('/prices',"PricesControllerApp@listar");
        Route::get('/prices/{id}', 'PricesControllerApp@visualizar');
        Route::post('/prices', 'PricesControllerApp@cadastrar');
        Route::patch('/prices/{id}', 'PricesControllerApp@editar');
        
        Route::get('/cities/{id}', 'CitiesControllerApp@visualizar');
        Route::get('/cities', 'CitiesControllerApp@listar');
        
        Route::get('/states/{id}', 'StatesControllerApp@visualizar');
        Route::get('/states', 'StatesControllerApp@listar');
        
        Route::get('/automakers', 'AutomakersControllerApp@listar');
        Route::get('/automakers/{id}', 'AutomakersControllerApp@visualizar');
        Route::post('/automakers', 'AutomakersControllerApp@cadastrar');
        Route::patch('/automakers/{id}', 'AutomakersControllerApp@editar');
        Route::delete('/automakers/{id}', 'AutomakersControllerApp@excluir');
        
        Route::get('/tickets', 'TicketsControllerApp@listar');
        Route::get('/tickets/{id}', 'TicketsControllerApp@visualizar');
        Route::post('/tickets', 'TicketsControllerApp@cadastrar');
        Route::patch('/tickets/{id}', 'TicketsControllerApp@editar');
        Route::delete('/tickets/{id}', 'TicketsControllerApp@excluir');
        Route::post('/tickets/relatorio-boletos', 'TicketsControllerApp@relatorio');
        Route::post('/tickets/generate', 'TicketsControllerApp@gerador');

        Route::get('/designs', 'DesignsControllerApp@listar');
        Route::get('/designs/{id}', 'DesignsControllerApp@visualizar');
        Route::post('/designs', 'DesignsControllerApp@cadastrar');
        Route::patch('/designs/{id}', 'DesignsControllerApp@editar');
        Route::delete('/designs/{id}', 'DesignsControllerApp@excluir');

        Route::get('/plans', 'PlansControllerApp@listar');
        Route::post('/plans', 'PlansControllerApp@cadastrar');
        Route::get('/plans/{id}', 'PlansControllerApp@visualizar');
        Route::patch('/plans/{id}', 'PlansControllerApp@editar');
        Route::delete('/plans/{id}', 'PlansControllerApp@excluir');

        Route::get('/regionals', 'RegionalsControllerApp@listar');
        Route::get('/regionals/{id}', 'RegionalsControllerApp@visualizar');
        Route::post('/regionals', 'RegionalsControllerApp@cadastrar');
        Route::patch('/regionals/{id}', 'RegionalsControllerApp@editar');
        Route::delete('/regionals/{id}', 'RegionalsControllerApp@excluir');
        
        Route::get('/surveys', 'SurveysControllerApp@listar');
        Route::post('/surveys/change-ative', 'SurveysControllerApp@changeAtive');
        Route::post('/surveys', 'SurveysControllerApp@cadastrar');
        Route::patch('/surveys/{id}', 'SurveysControllerApp@editar');
        Route::delete('/surveys/{id}', 'SurveysControllerApp@excluir');

        Route::get('/price-tables', 'priceTablesControllerApp@listar');
        Route::post('/price-tables', 'priceTablesControllerApp@cadastrar');
        Route::get('/price-tables/{id}', 'priceTablesControllerApp@visualizar');
        Route::patch('/price-tables/{id}', 'priceTablesControllerApp@editar');
        Route::delete('/price-tables/{id}', 'priceTablesControllerApp@excluir');

        Route::get('/plate', 'DesignsControllerApp@buscaPlaca');
        
        Route::get('/address-cep', 'AddressesControllerApp@addressCep');
        Route::get('/addresses/{id}', 'AddressesControllerApp@visualizar');

        Route::get('/balances', 'BalancesControllerApp@listar');
        
        Route::get('/solicitations/{id}', 'SolicitationsControllerApp@visualizar');
        Route::patch('/solicitations/{id}', 'SolicitationsControllerApp@editar');
        Route::get('/solicitations', 'SolicitationsControllerApp@listar');
        Route::post('/solicitations', 'SolicitationsControllerApp@cadastrar');
        
        Route::get('/accounts', 'AccountControllerApp@listar');
        Route::post('/accounts', 'AccountControllerApp@cadastrar');
        Route::get('/accounts/{id}', 'AccountControllerApp@visualizar');

        Route::get('/banks', 'BanksControllerApp@listar');
        Route::get('/banks/{id}', 'BanksControllerApp@visualizar');
        
        Route::get('/permissions', 'PermissionsControllerApp@listar');
        
        Route::get('/cooperatives', 'CooperativesControllerApp@listar');
        Route::get('/cooperatives/{id}', 'CooperativesControllerApp@visualizar');
        Route::post('/cooperatives', 'CooperativesControllerApp@cadastrar');
        Route::patch('/cooperatives/{id}', 'CooperativesControllerApp@editar');
        Route::delete('/cooperatives/{id}', 'CooperativesControllerApp@excluir');

        Route::get('/products', 'ProductsControllerApp@listar');
        Route::get('/products/{id}', 'ProductsControllerApp@visualizar');
        Route::post('/products', 'ProductsControllerApp@cadastrar');
        Route::patch('/products/{id}', 'ProductsControllerApp@editar');
        Route::delete('/products/{id}', 'ProductsControllerApp@excluir');
        
        Route::post('/get-relatorio', 'TicketsControllerApp@geraRelatorio');
        
        Route::get('/vehicles', 'VehiclesControllerApp@listar');
        Route::post('/vehicles/relatorio-veiculo', 'VehiclesControllerApp@relatorio');
        Route::get('/plan-products', 'VehiclesControllerApp@listarPlanProducts');
        Route::get('/plan-products/{id}', 'VehiclesControllerApp@visualizarPlanProducts');
        
        Route::get('/shipment-conects/{id}', 'ShipmentsControllerApp@conectVisualizar');
        
        Route::get('/shipments', 'ShipmentsControllerApp@listar');
        Route::post('/shipments', 'ShipmentsControllerApp@cadastrar');
        Route::get('/shipments/{id}', 'ShipmentsControllerApp@visualizar');
        Route::patch('/shipments/{id}', 'ShipmentsControllerApp@editar');
        Route::post('/get-remessa', 'ShipmentsControllerApp@geraRemessa');
        Route::post('/get-ticket', 'ShipmentsControllerApp@getTicket');
        Route::post('/retorno-remessa', 'ShipmentsControllerApp@processaRetornoRemessa');
        
        Route::get('/providers', 'ProvidersControllerApp@listar');
        Route::get('/providers/{id}', 'ProvidersControllerApp@visualizar');
        Route::post('/providers', 'ProvidersControllerApp@cadastrar');
        Route::patch('/providers/{id}', 'ProvidersControllerApp@editar');
        Route::delete('/providers/{id}', 'ProvidersControllerApp@excluir');

        Route::get('/events', 'EventsControllerApp@listar');
        Route::post('/events', 'EventsControllerApp@cadastrar');
        Route::get('/events/{id}', 'EventsControllerApp@visualizar');
        Route::patch('/events/{id}', 'EventsControllerApp@editar');
        Route::delete('/events/{id}', 'EventsControllerApp@excluir');

        Route::get('/additional-budgets', 'AdditionalBudgetsControllerApp@listar');
        Route::post('/additional-budgets', 'AdditionalBudgetsControllerApp@cadastrar');
        Route::get('/additional-budgets/{id}', 'AdditionalBudgetsControllerApp@visualizar');
        Route::patch('/additional-budgets/{id}', 'AdditionalBudgetsControllerApp@editar');
        Route::delete('/additional-budgets/{id}', 'AdditionalBudgetsControllerApp@excluir');

        Route::get('/claims', 'ClaimsControllerApp@listar');
        Route::post('/claims', 'ClaimsControllerApp@cadastrar');
        Route::get('/claims/{id}', 'ClaimsControllerApp@visualizar');
        Route::patch('/claims/{id}', 'ClaimsControllerApp@editar');
        Route::delete('/claims/{id}', 'ClaimsControllerApp@excluir');
        
        Route::get('/reference-audios', 'referenceAudiosControllerApp@listar');

        Route::get('/reference-images', 'referenceImagesControllerApp@listar');
        Route::post('/reference-images', 'referenceImagesControllerApp@cadastrar');
        Route::patch('/reference-images/{id}', 'referenceImagesControllerApp@editar');

        Route::get('/documents', 'DocumentsControllerApp@listar');
        Route::post('/documents/issue', 'DocumentsControllerApp@geraDocumento');
        Route::post('/documents', 'DocumentsControllerApp@cadastrar');
        Route::get('/documents/{id}', 'DocumentsControllerApp@visualizar');
        Route::patch('/documents/{id}', 'DocumentsControllerApp@editar');
        Route::delete('/documents/{id}', 'DocumentsControllerApp@excluir');

        Route::get('/groups', 'DocumentsControllerApp@listaGrupos');
        Route::post('/groups', 'DocumentsControllerApp@cadastrarGrupos');

        Route::get('/global-configs', 'GlobalConfigsControllerApp@visualizar');
        Route::patch('/global-configs/{id}', 'GlobalConfigsControllerApp@editar');

        // Route::get('/histories/{id}',"HistoriesControllerApp@visualizar");
    });
});