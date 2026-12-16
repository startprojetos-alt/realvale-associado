<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;

use App\Event;
use App\Account;
use App\Address;
use App\Claim;
use App\ReferenceImage;
use App\ReferenceAudio;

class EventsControllerApp extends Controller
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
        $include = $this->getInclude($request,Event::class);
        $parametros = $this->getParametros($request);

        $user = $request->user();
        $event = Event::findOrFail( (int) $id);
        
        if ($include) {
          $event->load($include);
        }

        return $this->getJsonApiResponse($event,$this->getInclude($request));

      } catch (Exception $e) {
        return $this->errorHandle($e, mensagemFinal("proprioUsuario"));
      }
    }
          
    public function listar(Request $request){
      try {

        // -*- visualizar os dados iniciais para a logica
        $include = $this->getInclude($request,Event::class); // busca o parametro include da requisição
        $parametros = $this->getParametros($request); // busca todos os outros parametros da requisição
        // $user = $request->user(); // busca os dados do usuario logado
        // -*- variaveis de controle
        // $unica = false;
        // -*- inicia a consulta
        $query = Event::selectRaw(getCampos(Event::class,true));

        if (isset($parametros['status'])) {
          $query->where('status',$parametros['status']);
        }

        $resultado = $query->get();

        if (isset($parametros['paginacao'])) {
          $meta = $this->criaPaginacao($query, $parametros, Event::class);
        }else{
            $meta = null;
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
          $include = $this->getInclude($request,Event::class);
          $userRquest = $request->user();
          $dadosLog = [];
          $logRelacionamentos = [];
          // $userDB = $relacionamentos["user"]['data'];
          
          if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'])) {
            throw new Exception("backEnd.erro.user.notPermission");
          }

          $event = new Event();
          
          $event->status = $attributes['status'];
          $event->name = $attributes['name'];
          $event->description = $attributes['description'];
          
          if ($relacionamentos["product"]["data"]) {
            $event->product_id = $relacionamentos["product"]["data"]['id'];
          }

          if(!$event->save()){
            return $this->invalidOperation("backEnd.erro.event.salvar");
          }

          $resultado = Event::findOrFail( (int) $event->id);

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
        $include = $this->getInclude($request,Event::class);
        $userRquest = $request->user();
        $dadosLog = [];
        $logRelacionamentos = [];
        // $userDB = $relacionamentos["user"]['data'];
        
        if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'])) {
          throw new Exception("backEnd.erro.user.notPermission");
        }

        $event = Event::find($id);
        
        $event->status = $attributes['status'];
        $event->name = $attributes['name'];
        $event->description = $attributes['description'];
        
        if ($relacionamentos["product"]["data"]) {
          $event->product_id = $relacionamentos["product"]["data"]['id'];
        }else{
          $event->product_id = null;
        }

        if(!$event->save()){
          return $this->invalidOperation("backEnd.erro.event.salvar");
        }

        $resultado = Event::findOrFail( (int) $event->id);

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
          $include = $this->getInclude($request,Event::class);
          $userRequest = $request->user();

          if (!($userRequest->pegaPermissoes()['is_administrador'] || $userRequest->pegaPermissoes()['is_funcionario'])) {
              throw new Exception("backEnd.erro.user.notPermission");
          }
          $event = Event::findOrFail($id);
          $clains = Claim::where('event_id',$event->id)->get();
          if(isset($clains)){
            foreach ($clains as $claim) {
              $claim->event_id = null;
              if(!$claim->save()){
                return $this->invalidOperation("backEnd.erro.claim.edit");
              }
            }
          }
          
          $referencesImage = ReferenceImage::where('event_id',$event->id)->get();
          if(isset($referencesImage)){
            foreach ($referencesImage as $referenceImage) {
              $referenceImage->event_id = null;
              if(!$referenceImage->save()){
                return $this->invalidOperation("backEnd.erro.referenceImage.edit");
              }
            }
          }
          
          $referencesAudio = ReferenceAudio::where('event_id',$event->id)->get();
          if(isset($referencesAudio)){
            foreach ($referencesAudio as $referenceAudio) {
              $referenceAudio->event_id = null;
              if(!$referenceAudio->save()){
                return $this->invalidOperation("backEnd.erro.referenceAudio.edit");
              }
            }
          }

          if (!$event->delete()) {
              return $this->invalidOperation("backEnd.erro.event.delete");
          }
          
          return $this->getJsonApiResponse([]);
      } catch (Exception $e) {
        return $this->errorHandle($e,mensagemFinal("excluirAnexo"));
      }
    }
}