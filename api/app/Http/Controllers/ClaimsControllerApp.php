<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;

use App\Claim;
use App\Address;
use App\ClaimImage;

class ClaimsControllerApp extends Controller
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
        $include = $this->getInclude($request,Claim::class);
        $parametros = $this->getParametros($request);

        $user = $request->user();
        $claim = Claim::findOrFail( (int) $id);
        
        if ($include) {
          $claim->load($include);
        }
        
        if($claim->victim_cause){
          $claim->victim_cause = 'causador';
        }else{
          $claim->victim_cause = 'vitima';
        }
        
        return $this->getJsonApiResponse($claim,$this->getInclude($request));
      } catch (Exception $e) {
        return $this->errorHandle($e, mensagemFinal("proprioUsuario"));
      }
    }
          
    public function listar(Request $request){
      try {

        // -*- visualizar os dados iniciais para a logica
        $include = $this->getInclude($request,Claim::class); // busca o parametro include da requisição
        $parametros = $this->getParametros($request); // busca todos os outros parametros da requisição
        // $user = $request->user(); // busca os dados do usuario logado
        // -*- variaveis de controle
        // $unica = false;
        // -*- inicia a consulta
        $query = Claim::selectRaw(getCampos(Claim::class,true));


        if (isset($parametros['paginacao'])) {
          $meta = $this->criaPaginacao($query, $parametros, Claim::class);
        }else{
            $meta = null;
        }
        
        if (isset($parametros['last'])) {
          $query->orderBy('code','desc');
          $resultado = $query->first();
        }else{
          $resultado = $query->get();
        }

        if ($include) {
          $resultado->load($include);
        }
        
        return $this->getJsonApiResponse($resultado,$this->getInclude($request),$meta);

      } catch (Exception $e) {
        return $this->errorHandle($e, mensagemFinal("listarProduct"));
      }

    }

    public function cadastrar(Request $request){
      try {
          $jsonApiRequest = new JsonApiRequestService($request);
          $attributes = $jsonApiRequest->getAttributes();
          $relacionamentos = $jsonApiRequest->getRelationships();
          $parametros = $this->getParametros($request);
          $include = $this->getInclude($request,Claim::class);
          $userRquest = $request->user();
          $dadosLog = [];
          $logRelacionamentos = [];
          // $userDB = $relacionamentos["user"]['data'];
          
          if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'])) {
            throw new Exception("backEnd.erro.user.notPermission");
          }

          $claim = new Claim();

          $claim->code = $attributes['code'];
          $claim->person = $attributes['person'];
          $claim->telephone = $attributes['telephone'];
          $claim->status = $attributes['status'];
          $claim->date = $attributes['date'];
          $claim->participation = $attributes['participation'];
          $claim->total = $attributes['total'];
          $claim->legal_status = $attributes['legal_status'];
          
          if($attributes['victim_cause'] == 'vitima'){
            $claim->victim_cause = false;
          }else{
            $claim->victim_cause = true;
          }

          $claim->comments = $attributes['comments'];

          if (isset($relacionamentos["event"]['data'])) {
            $claim->event_id = $relacionamentos["event"]["data"]['id'];
          }
          
          if (isset($relacionamentos["vehicle"]['data'])) {
            $claim->vehicle_id = $relacionamentos["vehicle"]["data"]['id'];
          }
          
          if (isset($relacionamentos["regional"]['data'])) {
            $claim->regional_id = $relacionamentos["regional"]["data"]['id'];
          }

          if (isset($relacionamentos["provider"]['data'])) {
            $claim->provider_id = $relacionamentos["provider"]["data"]['id'];
          }

          if (isset($relacionamentos["address"]["data"])) {
            $address = new Address();
            
            $address->cep = $relacionamentos["address"]['data']['attributes']['cep'];
            if (isset($relacionamentos["address"]["data"]["relationships"]["state"])) {
              $address->state_id = $relacionamentos["address"]["data"]["relationships"]["state"]["data"]["id"];
            }
            if (isset($relacionamentos["address"]["data"]["relationships"]["city"])) {
              $address->city_id = $relacionamentos["address"]["data"]["relationships"]["city"]["data"]["id"];
            }

            if(!$address->save()){
              return $this->invalidOperation("backEnd.erro.address.salvar");
            }
            $claim->address_id = $address->id;
          }

          if(!$claim->save()){
            return $this->invalidOperation("backEnd.erro.claim.salvar");
          }
          
          if(isset($relacionamentos["claimImages"]["data"])){
            foreach ($relacionamentos["claimImages"]["data"] as $claimImageDB) {
                $claimImage = new ClaimImage();
                $claimImage->claim_id = $claim->id;
                $claimImage->reference_image_id = $claimImageDB["relationships"]["referenceImage"]["data"]["id"];
                $claimImage->blob = $claimImageDB["attributes"]['blob'];
                  
                if(!$claimImage->save()){
                  return $this->invalidOperation("backEnd.erro.claimImage.salvar");
                }
            }
          }

          $resultado = Claim::findOrFail( (int) $claim->id);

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
        $include = $this->getInclude($request,Claim::class);
        $userRquest = $request->user();
        $dadosLog = [];
        $logRelacionamentos = [];
        // $userDB = $relacionamentos["user"]['data'];
        
        if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'])) {
          throw new Exception("backEnd.erro.user.notPermission");
        }
      
        $claim = Claim::findOrFail($id);

        $claim->code = $attributes['code'];
        $claim->person = $attributes['person'];
        $claim->telephone = $attributes['telephone'];
        $claim->status = $attributes['status'];
        $claim->date = $attributes['date'];
        $claim->participation = $attributes['participation'];
        $claim->total = $attributes['total'];
        $claim->legal_status = $attributes['legal_status'];
        
        if($attributes['victim_cause'] == 'vitima'){
          $claim->victim_cause = false;
        }else{
          $claim->victim_cause = true;
        }

        $claim->comments = $attributes['comments'];

        if (isset($relacionamentos["event"]['data'])) {
          $claim->event_id = $relacionamentos["event"]["data"]['id'];
        }
        
        if (isset($relacionamentos["vehicle"]['data'])) {
          $claim->vehicle_id = $relacionamentos["vehicle"]["data"]['id'];
        }
        
        if (isset($relacionamentos["regional"]['data'])) {
          $claim->regional_id = $relacionamentos["regional"]["data"]['id'];
        }

        if (isset($relacionamentos["provider"]['data'])) {
          $claim->provider_id = $relacionamentos["provider"]["data"]['id'];
        }

        if (isset($relacionamentos["address"]["data"])) {
          $address = new Address();
          
          $address->cep = $relacionamentos["address"]['data']['attributes']['cep'];
          if (isset($relacionamentos["address"]["data"]["relationships"]["state"])) {
            $address->state_id = $relacionamentos["address"]["data"]["relationships"]["state"]["data"]["id"];
          }
          if (isset($relacionamentos["address"]["data"]["relationships"]["city"])) {
            $address->city_id = $relacionamentos["address"]["data"]["relationships"]["city"]["data"]["id"];
          }

          if(!$address->save()){
            return $this->invalidOperation("backEnd.erro.address.salvar");
          }
          $claim->address_id = $address->id;
        }

        if(!$claim->save()){
          return $this->invalidOperation("backEnd.erro.claim.salvar");
        }
        
        if(isset($relacionamentos["claimImages"]["data"])){
          foreach ($relacionamentos["claimImages"]["data"] as $claimImageDB) {
              $claimImage = new ClaimImage();
              if($claimImageDB['id']){
                $claimImage = ClaimImage::findOrFail($claimImageDB['id']);
              }
              $claimImage->claim_id = $claim->id;
              $claimImage->reference_image_id = $claimImageDB["relationships"]["referenceImage"]["data"]["id"];
              $claimImage->blob = $claimImageDB["attributes"]['blob'];
                
              if(!$claimImage->save()){
                return $this->invalidOperation("backEnd.erro.claimImage.salvar");
              }
          }
        }

        $resultado = Claim::findOrFail( (int) $claim->id);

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
          $include = $this->getInclude($request,AdditionalBudget::class);
          $userRequest = $request->user();

          if (!($userRequest->pegaPermissoes()['is_administrador'] || $userRequest->pegaPermissoes()['is_funcionario'])) {
              throw new Exception("backEnd.erro.user.notPermission");
          }

          $claimImages = ClaimImage::where('claim_id',$id)->get();

          foreach ($claimImages as $claimImage) {
            if (!$claimImage->delete()) {
                return $this->invalidOperation("backEnd.erro.claimImage.delete");
            }
          }

          $claim = Claim::findOrFail($id);
          $address = Address::find($claim->address_id);

          if (!$claim->delete()) {
              return $this->invalidOperation("backEnd.erro.claim.delete");
          }

          if (!$address->delete()) {
              return $this->invalidOperation("backEnd.erro.address.delete");
          }
          
          return $this->getJsonApiResponse([]);
      } catch (Exception $e) {
        return $this->errorHandle($e,mensagemFinal("excluirAnexo"));
      }
    }
}