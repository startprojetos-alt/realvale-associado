<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;

use App\PriceTable;
use App\Table;

class priceTablesControllerApp extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function __construct(Response $response)
    {
        $this->response = $response;
    }
          
    public function listar(Request $request){
      try {

        // -*- visualizar os dados iniciais para a logica
        $include = $this->getInclude($request,PriceTable::class); // busca o parametro include da requisição
        $parametros = $this->getParametros($request); // busca todos os outros parametros da requisição
        // $user = $request->user(); // busca os dados do usuario logado
        // -*- variaveis de controle
        // $unica = false;
        // -*- inicia a consulta
        $query = PriceTable::selectRaw(getCampos(PriceTable::class,true));

        $resultado = $query->get();

        if (isset($parametros['paginacao'])) {
          $meta = $this->criaPaginacao($query, $parametros, PriceTable::class);
        }else{
            $meta = null;
        }
        
        if ($include) {
          $resultado->load($include);
        }

        return $this->getJsonApiResponse($resultado,$this->getInclude($request),$meta);

      } catch (Exception $e) {
        return $this->errorHandle($e, mensagemFinal("listarPriceTable"));
      }

    }
    
    public function cadastrar(Request $request){
      try {
          $jsonApiRequest = new JsonApiRequestService($request);
          $attributes = $jsonApiRequest->getAttributes();
          $relacionamentos = $jsonApiRequest->getRelationships();
          $parametros = $this->getParametros($request);
          $include = $this->getInclude($request,PriceTable::class);
          $userRquest = $request->user();
          $dadosLog = [];
          $logRelacionamentos = [];
          // $userDB = $relacionamentos["user"]['data'];
          
          if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'])) {
            throw new Exception("backEnd.erro.user.notPermission");
          }

          $priceTable = new PriceTable();

          $priceTable->name = $attributes['name'];
          $priceTable->type = $attributes['type'];
          $priceTable->status = $attributes['status'];
          $priceTable->driver = $attributes['driver'];

          if(!$priceTable->save()){
            return $this->invalidOperation("backEnd.erro.priceTable.salvar");
          }

          if(isset($relacionamentos["designs"]['data'])){
            $PriceTableDesignsRelationships = $relacionamentos['designs']['data'];

            $designsIds = collect($PriceTableDesignsRelationships)->pluck("id")->toArray();
    
            $priceTable->designs()->attach($designsIds);
          }

          if(isset($relacionamentos["regionals"]['data'])){
            $PriceTableRegionalsRelationships = $relacionamentos['regionals']['data'];

            $regionalsIds = collect($PriceTableRegionalsRelationships)->pluck("id")->toArray();
    
            $priceTable->regionals()->attach($regionalsIds);
          }

          if(isset($relacionamentos["tables"]['data'])){
            foreach ($relacionamentos["tables"]['data'] as $tableDB) {
              $table = new Table();
              $table->quota = $tableDB["attributes"]["quota"];
              $table->start_range = $tableDB["attributes"]["start_range"];
              $table->end_range = $tableDB["attributes"]["end_range"];
              $table->type_monthly = $tableDB["attributes"]["type_monthly"];
              $table->value_monthly = $tableDB["attributes"]["value_monthly"];
              $table->franchise_type = $tableDB["attributes"]["franchise_type"];
              $table->minimum_monthly = $tableDB["attributes"]["minimum_monthly"];
              $table->use_tracker = $tableDB["attributes"]["use_tracker"];
              $table->tracker_value = $tableDB["attributes"]["tracker_value"];
              $table->price_table_id = $priceTable->id;
              if(!$table->save()){
                return $this->invalidOperation("backEnd.erro.priceTable.salvar");
              }
            }
          }

          $resultado = PriceTable::findOrFail( (int) $priceTable->id);

          if ($include) {
              $resultado->load($include);
          }

          return $this->getJsonApiResponse($resultado,$this->getInclude($request));
      } catch (Exception $e) {
        return $this->errorHandle($e,mensagemFinal("cadastrarNota"));
      }
    }

    public function visualizar(Request $request, $id){
      try {
        $includeSimple = $this->getInclude($request);
        $include = $this->getInclude($request,PriceTable::class);
        $parametros = $this->getParametros($request);

        $user = $request->user();
        $priceTable = PriceTable::findOrFail( (int) $id);
        
        if ($include) {
          $priceTable->load($include);
        }

        return $this->getJsonApiResponse($priceTable,$this->getInclude($request));

      } catch (Exception $e) {
        return $this->errorHandle($e, mensagemFinal("proprioUsuario"));
      }
    }

     public function editar(Request $request,$id){
      try {
        $jsonApiRequest = new JsonApiRequestService($request);
        $attributes = $jsonApiRequest->getAttributes();
        $relacionamentos = $jsonApiRequest->getRelationships();
        $parametros = $this->getParametros($request);
        $include = $this->getInclude($request,PriceTable::class);
        $userRquest = $request->user();

        $priceTable = PriceTable::find($id);
        $priceTable->name = $attributes['name'];
        $priceTable->type = $attributes['type'];
        $priceTable->status = $attributes['status'];
        $priceTable->driver = $attributes['driver'];

        if(!$priceTable->save()){
          return $this->invalidOperation("backEnd.erro.priceTable.salvar");
        }

        if(isset($relacionamentos["designs"]['data'])){
          $priceTable->designs()->detach();

          $PriceTableDesignsRelationships = $relacionamentos['designs']['data'];

          $designsIds = collect($PriceTableDesignsRelationships)->pluck("id")->toArray();
  
          $priceTable->designs()->attach($designsIds);
        }

        if(isset($relacionamentos["regionals"]['data'])){
          $priceTable->regionals()->detach();

          $PriceTableRegionalsRelationships = $relacionamentos['regionals']['data'];

          $regionalsIds = collect($PriceTableRegionalsRelationships)->pluck("id")->toArray();
  
          $priceTable->regionals()->attach($regionalsIds);
        }

        if(isset($relacionamentos["tables"]['data'])){

          $priceTable->load(['tables']);

          $tables  = $priceTable->tables->pluck('id')->toArray();
          
          $tablesNovos    = array_column($relacionamentos["tables"]["data"], 'id');

          $tablesExcluidos = array_diff($tables, $tablesNovos);

          $tablesExcluidosQuery = Table::whereIn('id',$tablesExcluidos);
          $tablesExcluidos = $tablesExcluidosQuery->get();
          foreach ($tablesExcluidos as $TableExcluido) {
            $TableExcluido->delete();
          }

          foreach ($relacionamentos["tables"]["data"] as $tableDB) {
            if(!$tableDB["id"]){
              $table = new Table();
            }else{
              $table = Table::find($tableDB["id"]);
            }

            $table->quota = $tableDB["attributes"]["quota"];
            $table->start_range = $tableDB["attributes"]["start_range"];
            $table->end_range = $tableDB["attributes"]["end_range"];
            $table->type_monthly = $tableDB["attributes"]["type_monthly"];
            $table->value_monthly = $tableDB["attributes"]["value_monthly"];
            $table->franchise_type = $tableDB["attributes"]["franchise_type"];
            $table->franchise_value = $tableDB["attributes"]["franchise_value"];
            $table->minimum_monthly = $tableDB["attributes"]["minimum_monthly"];
            $table->use_tracker = $tableDB["attributes"]["use_tracker"];
            $table->tracker_value = $tableDB["attributes"]["tracker_value"];
            $table->price_table_id = $priceTable->id;
            if(!$table->save()){
              return $this->invalidOperation("backEnd.erro.priceTable.salvar");
            }
          }
        }

        $resultado = PriceTable::findOrFail( (int) $priceTable->id);

        if ($include) {
            $resultado->load($include);
        }

        return $this->getJsonApiResponse($resultado,$this->getInclude($request));
      } catch (Exception $e) {
        return $this->errorHandle($e,mensagemFinal("cadastrarNota"));
      }
    }
    
    public function excluir(Request $request, $id){
      try {
          $parametros = $this->getParametros($request);
          $include = $this->getInclude($request,PriceTable::class);
          $userRequest = $request->user();

          if (!($userRequest->pegaPermissoes()['is_administrador'] || $userRequest->pegaPermissoes()['is_funcionario'])) {
              throw new Exception("backEnd.erro.user.notPermission");
          }

          $priceTable = PriceTable::findOrFail($id)->load(['tables']);
          $priceTable->designs()->detach();
          $priceTable->regionals()->detach();

          
          foreach ($priceTable->tables as $table) {
            if(!$table->delete()){
              return $this->invalidOperation("backEnd.erro.tables.delete");
            }
          }


          if (!$priceTable->delete()) {
              return $this->invalidOperation("backEnd.erro.priceTable.delete");
          }
          
          return $this->getJsonApiResponse([]);
      } catch (Exception $e) {
        return $this->errorHandle($e,mensagemFinal("excluirAnexo"));
      }
    }
}