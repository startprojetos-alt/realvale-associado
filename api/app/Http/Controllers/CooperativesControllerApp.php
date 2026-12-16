<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;

use App\Cooperative;
use App\Address;
use App\User;

class CooperativesControllerApp extends Controller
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

            $include = $this->getInclude($request,Cooperative::class);
            $parametros = $this->getParametros($request);
            $userRquest = $request->user();


            $query = Cooperative::selectRaw(getCampos(Cooperative::class,true));
           
            $valido = false;
            foreach ($userRquest->permissions as $permission) {
                if($permission->type == 'administrador' || $permission->type == 'funcionario'){
                    $valido = true;
                }
            }

            if (!$valido) {
                throw new Exception("backEnd.erro.solicitation.notPermission",404);
            }   

            if ($include) {
                $query->with($include);
            }

            if (isset($parametros['paginacao'])) {
                $meta = $this->criaPaginacao($query, $parametros, Cooperative::class);
            }else{
                $meta = null;
            }

            $resultado = $query->get();

            return $this->getJsonApiResponse($resultado,$this->getInclude($request),$meta);

        } catch (Exception $e) {
            return $this->errorHandle($e, mensagemFinal("listarPlan"));
        }

    }
    
    public function cadastrar(Request $request){
        try {
            $jsonApiRequest = new JsonApiRequestService($request);
            $attributes = $jsonApiRequest->getAttributes();
            $relacionamentos = $jsonApiRequest->getRelationships();
            $parametros = $this->getParametros($request);
            $include = $this->getInclude($request,Cooperative::class);
            $userRquest = $request->user();
            $dadosLog = [];
            $logRelacionamentos = [];
            // $userDB = $relacionamentos["user"]['data'];
            
            if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'])) {
              throw new Exception("backEnd.erro.user.notPermission");
            }
  
            $cooperative = new Cooperative();
  
            $address = new Address;
            $address->cep = $relacionamentos["address"]['data']['attributes']['cep'];
            $address->address = $relacionamentos["address"]['data']['attributes']['address'];
            $address->number = $relacionamentos["address"]['data']['attributes']['number'];
            $address->district = $relacionamentos["address"]['data']['attributes']['district'];
            $address->complement = $relacionamentos["address"]['data']['attributes']['complement'];
            $address->state_id = $relacionamentos["address"]["data"]["relationships"]["state"]["data"]["id"];
            $address->city_id = $relacionamentos["address"]["data"]["relationships"]["city"]["data"]["id"];
          
            if(!$address->save()){
              return $this->invalidOperation("backEnd.erro.cooperative.addressSalvar");
            }
  
            $cooperative->name = $attributes['name'];
            $cooperative->cnpj = $attributes['cnpj'];
            $cooperative->telephone = $attributes['telephone'];
            $cooperative->email = $attributes['email'];
            $cooperative->status = $attributes['status'];
            $cooperative->address_id = $address->id;
  
            if(!$cooperative->save()){
              return $this->invalidOperation("backEnd.erro.cooperative.salvar");
            }

            if(isset($relacionamentos["cities"]['data'])){
              $citiesRelationships = $relacionamentos['cities']['data'];
  
              $citiesIds = collect($citiesRelationships)->pluck("id")->toArray();
      
              $cooperative->cities()->attach($citiesIds);
            }
  
            $resultado = Cooperative::findOrFail( (int) $cooperative->id);
  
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
            $include = $this->getInclude($request,Cooperative::class);
            $userRquest = $request->user();
            $dadosLog = [];
            $logRelacionamentos = [];
            // $userDB = $relacionamentos["user"]['data'];
            
            if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'])) {
              throw new Exception("backEnd.erro.user.notPermission");
            }
  
            $cooperative = Cooperative::find($id);
  
            $address = Address::find($id);
            $address->cep = $relacionamentos["address"]['data']['attributes']['cep'];
            $address->address = $relacionamentos["address"]['data']['attributes']['address'];
            $address->number = $relacionamentos["address"]['data']['attributes']['number'];
            $address->district = $relacionamentos["address"]['data']['attributes']['district'];
            $address->complement = $relacionamentos["address"]['data']['attributes']['complement'];
            $address->state_id = $relacionamentos["address"]["data"]["relationships"]["state"]["data"]["id"];
            $address->city_id = $relacionamentos["address"]["data"]["relationships"]["city"]["data"]["id"];
          
            if(!$address->save()){
              return $this->invalidOperation("backEnd.erro.cooperative.addressSalvar");
            }
  
            $cooperative->name = $attributes['name'];
            $cooperative->cnpj = $attributes['cnpj'];
            $cooperative->telephone = $attributes['telephone'];
            $cooperative->email = $attributes['email'];
            $cooperative->status = $attributes['status'];
  
            if(!$cooperative->save()){
              return $this->invalidOperation("backEnd.erro.cooperative.salvar");
            }

            $atuaisCitiesIds = $cooperative->cities->pluck('id');
            $citiesIds = collect($relacionamentos['cities']['data'])->pluck("id");

            $citiesDeletedIds = $atuaisCitiesIds->diff($citiesIds);
            $newCitiesIds = $citiesIds->diff($atuaisCitiesIds);

            if (count($citiesDeletedIds)) {
              $cooperative->cities()->detach($citiesDeletedIds);
            }
            if (count($newCitiesIds)) {
              $cooperative->cities()->attach($newCitiesIds);
            }
  
            $resultado = Cooperative::findOrFail( (int) $cooperative->id);
  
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
            $include = $this->getInclude($request,Cooperative::class);
            $userRequest = $request->user();

            if (!($userRequest->pegaPermissoes()['is_administrador'] || $userRequest->pegaPermissoes()['is_funcionario'])) {
                throw new Exception("backEnd.erro.user.notPermission");
            }

            $cooperative = Cooperative::findOrFail($id)->load(['address','cities','users']);
            
            $users = User::where('cooperative_id',$cooperative->id)->get();

            if (isset($users)) {
              foreach ($users as $user) {
                $user->cooperative_id = null;
                if(!$user->save()){
                  return $this->invalidOperation("backEnd.erro.user.edit");
                }
              }
            }

            if($cooperative->users){
              $cooperative->users()->detach();
            }

            if($cooperative->cities){
              $cooperative->cities()->detach();
            }
            
            if (!$cooperative->delete()) {
                return $this->invalidOperation("backEnd.erro.user.addressDelete");
            }

            if (!$cooperative->address->delete()) {
                return $this->invalidOperation("backEnd.erro.user.addressDelete");
            }
            
            return $this->getJsonApiResponse([]);
        } catch (Exception $e) {
          return $this->errorHandle($e,mensagemFinal("excluirAnexo"));
        }
      }

      public function visualizar(Request $request,$id){
        try {
            $includeSimple = $this->getInclude($request);
            $include = $this->getInclude($request,Cooperative::class);
            $parametros = $this->getParametros($request);
    
            $user = $request->user();
            $cooperative = Cooperative::findOrFail( (int) $id);
    
            if ($include) {
              $cooperative->load($include);
            }
            
            return $this->getJsonApiResponse($cooperative,$this->getInclude($request));
        } catch (Exception $e) {
          return $this->errorHandle($e,mensagemFinal("cadastrarNota"));
        }
      }
}