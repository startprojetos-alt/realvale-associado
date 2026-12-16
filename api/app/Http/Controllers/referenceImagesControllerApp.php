<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;

use App\ReferenceImage;

class referenceImagesControllerApp extends Controller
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
        $include = $this->getInclude($request,ReferenceImage::class); // busca o parametro include da requisição
        $parametros = $this->getParametros($request); // busca todos os outros parametros da requisição
        // $user = $request->user(); // busca os dados do usuario logado
        // -*- variaveis de controle
        // $unica = false;
        // -*- inicia a consulta
        $query = ReferenceImage::selectRaw(getCampos(ReferenceImage::class,true));


        if (isset($parametros['paginacao'])) {
          $meta = $this->criaPaginacao($query, $parametros, ReferenceImage::class);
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

    public function cadastrar(Request $request){
      try {
          $jsonApiRequest = new JsonApiRequestService($request);
          $attributes = $jsonApiRequest->getAttributes();
          $relacionamentos = $jsonApiRequest->getRelationships();
          $parametros = $this->getParametros($request);
          $include = $this->getInclude($request,ReferenceImage::class);
          $userRquest = $request->user();
          $dadosLog = [];
          $logRelacionamentos = [];
          // $userDB = $relacionamentos["user"]['data'];
          
          if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'])) {
            throw new Exception("backEnd.erro.user.notPermission");
          }

          $referenceImage = new ReferenceImage();
          
          $referenceImage->description = $attributes['description'];
          $referenceImage->status = $attributes['status'];
          $referenceImage->image = $attributes['image'];
                    
          if (isset($relacionamentos["event"]['data'])) {
            $referenceImage->event_id = $relacionamentos["event"]["data"]['id'];
          }

          if(!$referenceImage->save()){
            return $this->invalidOperation("backEnd.erro.referenceImage.salvar");
          }

          $resultado = ReferenceImage::findOrFail( (int) $referenceImage->id);

          if ($include) {
              $resultado->load($include);
          }

          return $this->getJsonApiResponse($resultado,$this->getInclude($request));
      } catch (Exception $e) {
        return $this->errorHandle($e,mensagemFinal("cadastrarReferenceImage"));
      }
    }

    public function editar(Request $request,$id){
      try {
        $jsonApiRequest = new JsonApiRequestService($request);
        $attributes = $jsonApiRequest->getAttributes();
        $relacionamentos = $jsonApiRequest->getRelationships();
        $parametros = $this->getParametros($request);
        $include = $this->getInclude($request,ReferenceImage::class);
        $userRquest = $request->user();
        $dadosLog = [];
        $logRelacionamentos = [];
        // $userDB = $relacionamentos["user"]['data'];
        
        if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'])) {
          throw new Exception("backEnd.erro.user.notPermission");
        }
        $referenceImage = ReferenceImage::find($id);

        $referenceImage->description = $attributes['description'];
        $referenceImage->status = $attributes['status'];
        $referenceImage->image = $attributes['image'];
                  
        if (isset($relacionamentos["event"]['data'])) {
          $referenceImage->event_id = $relacionamentos["event"]["data"]['id'];
        }

        if(!$referenceImage->save()){
          return $this->invalidOperation("backEnd.erro.referenceImage.salvar");
        }

        $resultado = ReferenceImage::findOrFail( (int) $referenceImage->id);

        if ($include) {
            $resultado->load($include);
        }

        return $this->getJsonApiResponse($resultado,$this->getInclude($request));
      } catch (Exception $e) {
        return $this->errorHandle($e,mensagemFinal("cadastrarNota"));
      }
    }
    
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