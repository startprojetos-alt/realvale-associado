<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;

use App\Regional;
use App\Address;
use App\AdditionalBudget;
use App\Claim;
use App\User;
use App\Vehicle;
use DB;

class RegionalsControllerApp extends Controller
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

    public function visualizar(Request $request, $id){
      try {
        $includeSimple = $this->getInclude($request);
        $include = $this->getInclude($request,Regional::class);
        $parametros = $this->getParametros($request);

        $user = $request->user();
        $regional = Regional::findOrFail( (int) $id);

        if ($include) {
          $regional->load($include);
        }
        
        return $this->getJsonApiResponse($regional,$this->getInclude($request));

      } catch (Exception $e) {
        return $this->errorHandle($e, mensagemFinal("proprioUsuario"));
      }
    }
          
    public function listar(Request $request){
      try {

        // -*- visualizar os dados iniciais para a logica
        $include = $this->getInclude($request,Regional::class); // busca o parametro include da requisição
        $parametros = $this->getParametros($request); // busca todos os outros parametros da requisição
        // $user = $request->user(); // busca os dados do usuario logado
        // -*- variaveis de controle
        // $unica = false;
        // -*- inicia a consulta
        $query = Regional::selectRaw(getCampos(Regional::class,true));

        $resultado = $query->get();

        if (isset($parametros['paginacao'])) {
          $meta = $this->criaPaginacao($query, $parametros, Regional::class);
        }else{
            $meta = null;
        }

        return $this->getJsonApiResponse($resultado,$this->getInclude($request),$meta);

      } catch (Exception $e) {
        return $this->errorHandle($e, mensagemFinal("listarRegional"));
      }

    }

    public function cadastrar(Request $request){
      try {
          $jsonApiRequest = new JsonApiRequestService($request);
          $attributes = $jsonApiRequest->getAttributes();
          $relacionamentos = $jsonApiRequest->getRelationships();
          $parametros = $this->getParametros($request);
          $include = $this->getInclude($request,Regional::class);
          $userRquest = $request->user();
          $dadosLog = [];
          $logRelacionamentos = [];
          // $userDB = $relacionamentos["user"]['data'];
          
          if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'])) {
            throw new Exception("backEnd.erro.user.notPermission");
          }

          $regional = new Regional();

          $address = new Address;
          $address->cep = $relacionamentos["address"]['data']['attributes']['cep'];
          $address->address = $relacionamentos["address"]['data']['attributes']['address'];
          $address->number = $relacionamentos["address"]['data']['attributes']['number'];
          $address->district = $relacionamentos["address"]['data']['attributes']['district'];
          $address->complement = $relacionamentos["address"]['data']['attributes']['complement'];
          $address->state_id = $relacionamentos["address"]["data"]["relationships"]["state"]["data"]["id"];
          $address->city_id = $relacionamentos["address"]["data"]["relationships"]["city"]["data"]["id"];
        
          if(!$address->save()){
            return $this->invalidOperation("backEnd.erro.regional.addressSalvar");
          }

          $regional->name = $attributes['name'];
          $regional->cnpj = $attributes['cnpj'];
          $regional->telephone = $attributes['telephone'];
          $regional->email = $attributes['email'];
          $regional->status = $attributes['status'];
          $regional->address_id = $address->id;

          if(!$regional->save()){
            return $this->invalidOperation("backEnd.erro.regional.salvar");
          }

          if(isset($relacionamentos["users"]['data'])){
            $usersRelationships = $relacionamentos['users']['data'];

            $usersIds = collect($usersRelationships)->pluck("id")->toArray();
    
            $regional->users()->attach($usersIds);
          }

          if(isset($relacionamentos["cities"]['data'])){
            $citiesRelationships = $relacionamentos['cities']['data'];

            $citiesIds = collect($citiesRelationships)->pluck("id")->toArray();
    
            $regional->cities()->attach($citiesIds);
          }

          if(isset($relacionamentos["priceTables"]['data'])){
            $priceTablesRelationships = $relacionamentos['priceTables']['data'];

            $priceTablesIds = collect($priceTablesRelationships)->pluck("id")->toArray();
    
            $regional->priceTables()->attach($priceTablesIds);

          }

          $resultado = Regional::findOrFail( (int) $regional->id);

          if ($include) {
              $resultado->load($include);
          }

          return $this->getJsonApiResponse($resultado,$this->getInclude($request));
      } catch (Exception $e) {
        return $this->errorHandle($e,mensagemFinal("cadastrarNota"));
      }
    }

    public function editar(Request $request,$id){
      try {
        $jsonApiRequest = new JsonApiRequestService($request);
        $attributes = $jsonApiRequest->getAttributes();
        $relacionamentos = $jsonApiRequest->getRelationships();
        $parametros = $this->getParametros($request);
        $include = $this->getInclude($request,Regional::class);
        $userRquest = $request->user();

        $regional = Regional::find($id);
        
        $address = Address::find($regional->address_id);

        $address->cep = $relacionamentos["address"]['data']['attributes']['cep'];
        $address->address = $relacionamentos["address"]['data']['attributes']['address'];
        $address->number = $relacionamentos["address"]['data']['attributes']['number'];
        $address->district = $relacionamentos["address"]['data']['attributes']['district'];
        $address->complement = $relacionamentos["address"]['data']['attributes']['complement'];
        $address->state_id = $relacionamentos["address"]["data"]["relationships"]["state"]["data"]["id"];
        $address->city_id = $relacionamentos["address"]["data"]["relationships"]["city"]["data"]["id"];
      
        if(!$address->save()){
          return $this->invalidOperation("backEnd.erro.regional.addressSalvar");
        }

        $regional->name = $attributes['name'];
        $regional->cnpj = $attributes['cnpj'];
        $regional->telephone = $attributes['telephone'];
        $regional->email = $attributes['email'];
        $regional->status = $attributes['status'];
        $regional->address_id = $address->id;

        if(!$regional->save()){
          return $this->invalidOperation("backEnd.erro.regional.salvar");
        }

        $atuaisUsersIds = $regional->users->pluck('id');
        $usersIds = collect($relacionamentos['users']['data'])->pluck("id");

        $usersDeletedIds = $atuaisUsersIds->diff($usersIds);
        $newUsersIds = $usersIds->diff($atuaisUsersIds);

        if (count($usersDeletedIds)) {
          $regional->users()->detach($usersDeletedIds);
        }
        if (count($newUsersIds)) {
          $regional->users()->attach($newUsersIds);
        }


        $atuaisCitiesIds = $regional->cities->pluck('id');
        $citiesIds = collect($relacionamentos['cities']['data'])->pluck("id");

        $citiesDeletedIds = $atuaisCitiesIds->diff($citiesIds);
        $newCitiesIds = $citiesIds->diff($atuaisCitiesIds);

        if (count($citiesDeletedIds)) {
          $regional->cities()->detach($citiesDeletedIds);
        }
        if (count($newCitiesIds)) {
          $regional->cities()->attach($newCitiesIds);
        }


        $atuaisPriceTablesIds = $regional->priceTables->pluck('id');
        $priceTablesIds = collect($relacionamentos['priceTables']['data'])->pluck("id");

        $priceTablesDeletedIds = $atuaisPriceTablesIds->diff($priceTablesIds);
        $newPriceTablesIds = $priceTablesIds->diff($atuaisPriceTablesIds);

        if (count($priceTablesDeletedIds)) {
          $regional->priceTables()->detach($priceTablesDeletedIds);
        }
        if (count($newPriceTablesIds)) {
          $regional->priceTables()->attach($newPriceTablesIds);
        }

        $resultado = Regional::findOrFail( (int) $regional->id);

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
          $include = $this->getInclude($request,Regional::class);
          $userRequest = $request->user();

          if (!($userRequest->pegaPermissoes()['is_administrador'] || $userRequest->pegaPermissoes()['is_funcionario'])) {
              throw new Exception("backEnd.erro.user.notPermission");
          }

          $regional = Regional::findOrFail($id);

          $additionalBudgets = AdditionalBudget::where('regional_id',$regional->id)->get();
          if (isset($additionalBudgets)) {
            foreach ($additionalBudgets as $additionalBudget) {
              $additionalBudget->regional_id = null;
              if(!$additionalBudget->save()){
                return $this->invalidOperation("backEnd.erro.additionalBudget.edit");
              }
            }
          }

          
          $claims = Claim::where('regional_id',$regional->id)->get();
          if (isset($claims)) {
            foreach ($claims as $claim) {
              $claim->regional_id = null;
              if(!$claim->save()){
                return $this->invalidOperation("backEnd.erro.claim.edit");
              }
            }
          }
          
          
          $users = User::where('regional_id',$regional->id)->get();
          if (isset($users)) {
            foreach ($users as $user) {
              $user->regional_id = null;
              if(!$user->save()){
                return $this->invalidOperation("backEnd.erro.user.edit");
              }
            }
          }
          
          
          $vehicles = Vehicle::where('regional_id',$regional->id)->get();
          if (isset($vehicles)) {
            foreach ($vehicles as $vehicle) {
              $vehicle->regional_id = null;
              if(!$vehicle->save()){
                return $this->invalidOperation("backEnd.erro.vehicle.edit");
              }
            }
          }

          if(isset($regional->plans)){
            $regional->plans()->detach();
          }
          
          if(isset($regional->users)){
            $regional->users()->detach();
          }
  
          if(isset($regional->cities)){
            $regional->cities()->detach();
          }
  
          if(isset($regional->priceTables)){
            $regional->priceTables()->detach();  
          }
          
          if (!$regional->delete()) {
              return $this->invalidOperation("backEnd.erro.user.delete");
          }

          if (!$regional->address->delete()) {
              return $this->invalidOperation("backEnd.erro.user.addressDelete");
          }
          
          return $this->getJsonApiResponse([]);
      } catch (Exception $e) {
        return $this->errorHandle($e,mensagemFinal("excluirAnexo"));
      }
    }
}