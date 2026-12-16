<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;

use App\ReferenceAudio;

class referenceAudiosControllerApp extends Controller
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

    // public function visualizar(Request $request, $id){
    //   try {
    //     $includeSimple = $this->getInclude($request);
    //     $include = $this->getInclude($request,AdditionalBudget::class);
    //     $parametros = $this->getParametros($request);

    //     $user = $request->user();
    //     $additionalBudget = AdditionalBudget::findOrFail( (int) $id);
        
    //     if ($include) {
    //       $additionalBudget->load($include);
    //     }

    //     return $this->getJsonApiResponse($additionalBudget,$include);

    //   } catch (Exception $e) {
    //     return $this->errorHandle($e, mensagemFinal("proprioUsuario"));
    //   }
    // }
          
    public function listar(Request $request){
      try {

        // -*- visualizar os dados iniciais para a logica
        $include = $this->getInclude($request,ReferenceAudio::class); // busca o parametro include da requisição
        $parametros = $this->getParametros($request); // busca todos os outros parametros da requisição
        // $user = $request->user(); // busca os dados do usuario logado
        // -*- variaveis de controle
        // $unica = false;
        // -*- inicia a consulta
        $query = ReferenceAudio::selectRaw(getCampos(ReferenceAudio::class,true));


        if (isset($parametros['paginacao'])) {
          $meta = $this->criaPaginacao($query, $parametros, ReferenceAudio::class);
        }else{
            $meta = null;
        }
        
        $resultado = $query->get();
        if ($include) {
          $resultado->load($include);
        }
        
        return $this->getJsonApiResponse($resultado,$this->getInclude($request),$meta);

      } catch (Exception $e) {
        return $this->errorHandle($e, mensagemFinal("listarProduct"));
      }

    }

    // public function cadastrar(Request $request){
    //   try {
    //       $jsonApiRequest = new JsonApiRequestService($request);
    //       $attributes = $jsonApiRequest->getAttributes();
    //       $relacionamentos = $jsonApiRequest->getRelationships();
    //       $parametros = $this->getParametros($request);
    //       $include = $this->getInclude($request,AdditionalBudget::class);
    //       $userRquest = $request->user();
    //       $dadosLog = [];
    //       $logRelacionamentos = [];
    //       // $userDB = $relacionamentos["user"]['data'];
          
    //       if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'])) {
    //         throw new Exception("backEnd.erro.user.notPermission");
    //       }

    //       $additionalBudget = new AdditionalBudget();

    //       $additionalBudget->event = $attributes['event'];
    //       $additionalBudget->status = $attributes['status'];
    //       $additionalBudget->part = $attributes['part'];
    //       $additionalBudget->date = $attributes['date'];
    //       $additionalBudget->participation = $attributes['participation'];
    //       $additionalBudget->value = $attributes['value'];
    //       $additionalBudget->legalStatus = $attributes['legalStatus'];
    //       $additionalBudget->victim_causing = $attributes['victim_causing'];
    //       $additionalBudget->telephone = $attributes['telephone'];
    //       $additionalBudget->comments = $attributes['comments'];
          
          
    //       if (isset($relacionamentos["regional"]['data'])) {
    //         $additionalBudget->regional_id = $relacionamentos["regional"]["data"]['id'];
    //       }
          
    //       if (isset($relacionamentos["provider"]['data'])) {
    //         $additionalBudget->provider_id = $relacionamentos["provider"]["data"]['id'];
    //       }
          
    //       if (isset($relacionamentos["associate"]['data'])) {
    //         $additionalBudget->associate_id = $relacionamentos["associate"]["data"]['id'];
    //       }
          
    //       if (isset($relacionamentos["vehicle"]['data'])) {
    //         $additionalBudget->vehicle_id = $relacionamentos["vehicle"]["data"]['id'];
    //       }

    //       if (isset($relacionamentos["address"]["data"])) {
    //         $address = new Address();
            
    //         $address->cep = $relacionamentos["address"]['data']['attributes']['cep'];
    //         if (isset($relacionamentos["address"]["data"]["relationships"]["state"])) {
    //           $address->state_id = $relacionamentos["address"]["data"]["relationships"]["state"]["data"]["id"];
    //         }
    //         if (isset($relacionamentos["address"]["data"]["relationships"]["city"])) {
    //           $address->city_id = $relacionamentos["address"]["data"]["relationships"]["city"]["data"]["id"];
    //         }

    //         if(!$address->save()){
    //           return $this->invalidOperation("backEnd.erro.address.salvar");
    //         }
    //         $additionalBudget->address_id = $address->id;
    //       }

    //       if(!$additionalBudget->save()){
    //         return $this->invalidOperation("backEnd.erro.additionalBudget.salvar");
    //       }

    //       $resultado = AdditionalBudget::findOrFail( (int) $additionalBudget->id);

    //       if ($include) {
    //           $resultado->load($include);
    //       }

    //       return $this->getJsonApiResponse($resultado,$this->getInclude($request));
    //   } catch (Exception $e) {
    //     return $this->errorHandle($e,mensagemFinal("cadastrarNota"));
    //   }
    // }

    // public function editar(Request $request,$id){
    //   try {
    //     $jsonApiRequest = new JsonApiRequestService($request);
    //     $attributes = $jsonApiRequest->getAttributes();
    //     $relacionamentos = $jsonApiRequest->getRelationships();
    //     $parametros = $this->getParametros($request);
    //     $include = $this->getInclude($request,AdditionalBudget::class);
    //     $userRquest = $request->user();
    //     $dadosLog = [];
    //     $logRelacionamentos = [];
    //     // $userDB = $relacionamentos["user"]['data'];
        
    //     if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'])) {
    //       throw new Exception("backEnd.erro.user.notPermission");
    //     }
    //     $additionalBudget = AdditionalBudget::find($id);

    //     $additionalBudget->event = $attributes['event'];
    //     $additionalBudget->status = $attributes['status'];
    //     $additionalBudget->part = $attributes['part'];
    //     $additionalBudget->date = $attributes['date'];
    //     $additionalBudget->participation = $attributes['participation'];
    //     $additionalBudget->value = $attributes['value'];
    //     $additionalBudget->legalStatus = $attributes['legalStatus'];
    //     $additionalBudget->victim_causing = $attributes['victim_causing'];
    //     $additionalBudget->telephone = $attributes['telephone'];
    //     $additionalBudget->comments = $attributes['comments'];
        
        
    //     if (isset($relacionamentos["regional"]['data'])) {
    //       $additionalBudget->regional_id = $relacionamentos["regional"]["data"]['id'];
    //     }
        
    //     if (isset($relacionamentos["provider"]['data'])) {
    //       $additionalBudget->provider_id = $relacionamentos["provider"]["data"]['id'];
    //     }
        
    //     if (isset($relacionamentos["associate"]['data'])) {
    //       $additionalBudget->associate_id = $relacionamentos["associate"]["data"]['id'];
    //     }
        
    //     if (isset($relacionamentos["vehicle"]['data'])) {
    //       $additionalBudget->vehicle_id = $relacionamentos["vehicle"]["data"]['id'];
    //     }

    //     if(!$additionalBudget->save()){
    //       return $this->invalidOperation("backEnd.erro.additionalBudget.salvar");
    //     }

    //     if (isset($relacionamentos["address"]["data"])) {
    //       $address = Address::find($additionalBudget->address_id);
          
    //       $address->cep = $relacionamentos["address"]['data']['attributes']['cep'];
    //       if (isset($relacionamentos["address"]["data"]["relationships"]["state"])) {
    //         $address->state_id = $relacionamentos["address"]["data"]["relationships"]["state"]["data"]["id"];
    //       }
    //       if (isset($relacionamentos["address"]["data"]["relationships"]["city"])) {
    //         $address->city_id = $relacionamentos["address"]["data"]["relationships"]["city"]["data"]["id"];
    //       }

    //       if(!$address->save()){
    //         return $this->invalidOperation("backEnd.erro.address.salvar");
    //       }
    //     }

    //     $resultado = AdditionalBudget::findOrFail( (int) $additionalBudget->id);

    //     if ($include) {
    //         $resultado->load($include);
    //     }

    //     return $this->getJsonApiResponse($resultado,$this->getInclude($request));
    //   } catch (Exception $e) {
    //     return $this->errorHandle($e,mensagemFinal("cadastrarNota"));
    //   }
    // }
    
    // public function excluir(Request $request, $id){
    //   try {
    //       $parametros = $this->getParametros($request);
    //       $include = $this->getInclude($request,AdditionalBudget::class);
    //       $userRequest = $request->user();

    //       if (!($userRequest->pegaPermissoes()['is_administrador'] || $userRequest->pegaPermissoes()['is_funcionario'])) {
    //           throw new Exception("backEnd.erro.user.notPermission");
    //       }
    //       $additionalBudget = AdditionalBudget::findOrFail($id);
    //       $address = Address::find($additionalBudget->address_id);

    //       if (!$additionalBudget->delete()) {
    //           return $this->invalidOperation("backEnd.erro.additionalBudget.delete");
    //       }

    //       if (!$address->delete()) {
    //           return $this->invalidOperation("backEnd.erro.address.delete");
    //       }
          
    //       return $this->getJsonApiResponse([]);
    //   } catch (Exception $e) {
    //     return $this->errorHandle($e,mensagemFinal("excluirAnexo"));
    //   }
    // }
}