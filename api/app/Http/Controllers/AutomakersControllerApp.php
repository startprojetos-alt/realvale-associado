<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;

use App\Automaker;

class AutomakersControllerApp extends Controller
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
          $include = $this->getInclude($request,Automaker::class); // busca o parametro include da requisição
          $parametros = $this->getParametros($request); // busca todos os outros parametros da requisição
          // $user = $request->user(); // busca os dados do usuario logado
          // -*- variaveis de controle
          // $unica = false;
          // -*- inicia a consulta
          $query = Automaker::selectRaw(getCampos(Automaker::class,true));

          if (isset($parametros['paginacao'])) {
            $meta = $this->criaPaginacao($query, $parametros, Automaker::class);
          }else{
              $meta = null;
          }

          $resultado = $query->get();

          return $this->getJsonApiResponse($resultado,$this->getInclude($request),$meta);
  
        } catch (Exception $e) {
          return $this->errorHandle($e, mensagemFinal("listarAutomaker"));
        }
  
      }
      
      public function visualizar(Request $request, $id){
        try {
    
          $parametros = $this->getParametros($request);
          $include = $this->getInclude($request);
    
          $resultado = Automaker::findOrFail( (int) $id);
    
          if ($include) {
            $resultado->load($include);
          }
    
          if (!$resultado) {
            return $this->invalidOperation("backEnd.erro.automaker.ausente");
          }
    
          return $this->getJsonApiResponse($resultado,$this->getInclude($request));
    
        } catch (Exception $e) {
          return $this->errorHandle($e, mensagemFinal("visualizarAutomaker"));
        }
      }

      public function cadastrar(Request $request){
        try {
            $jsonApiRequest = new JsonApiRequestService($request);
            $attributes = $jsonApiRequest->getAttributes();
            $relacionamentos = $jsonApiRequest->getRelationships();
            $parametros = $this->getParametros($request);
            $include = $this->getInclude($request,Automaker::class);
            $userRquest = $request->user();
            $dadosLog = [];
            $logRelacionamentos = [];
            // $userDB = $relacionamentos["user"]['data'];
            
            if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'])) {
              throw new Exception("backEnd.erro.user.notPermission");
            }
  
            $automaker = new Automaker();
  
            $automaker->name = $attributes['name'];
            $automaker->status = $attributes['status'];
            $automaker->standard = $attributes['standard'];
            $automaker->type = $attributes['type'];

            if(!$automaker->save()){
              return $this->invalidOperation("backEnd.erro.automaker.salvar");
            }
            
            $resultado = Automaker::findOrFail( (int) $automaker->id);
  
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
            $include = $this->getInclude($request,Plan::class);
            $userRquest = $request->user();
            $dadosLog = [];
            $logRelacionamentos = [];
            // $userDB = $relacionamentos["user"]['data'];
            
            if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'])) {
              throw new Exception("backEnd.erro.user.notPermission");
            }

            $automaker = Automaker::find($id);
  
            $automaker->name = $attributes['name'];
            $automaker->status = $attributes['status'];
            $automaker->standard = $attributes['standard'];
            $automaker->type = $attributes['type'];

            if(!$automaker->save()){
              return $this->invalidOperation("backEnd.erro.automaker.salvar");
            }
  
            $resultado = Automaker::findOrFail( (int) $automaker->id);
  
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
            $include = $this->getInclude($request,Automaker::class);
            $userRequest = $request->user();
  
            if (!($userRequest->pegaPermissoes()['is_administrador'] || $userRequest->pegaPermissoes()['is_funcionario'])) {
                throw new Exception("backEnd.erro.user.notPermission");
            }
  
            $automaker = Automaker::findOrFail($id)->load(['designs']);
            
            foreach ($automaker->designs as $design) {
              if(isset($design->priceTables)){
                $design->priceTables()->detach();
              }
              
              if(!$design->delete()){
                return $this->invalidOperation("backEnd.erro.design.delete");
              }
            }

            if (!$automaker->delete()) {
                return $this->invalidOperation("backEnd.erro.automaker.delete");
            }
            
            return $this->getJsonApiResponse([]);
        } catch (Exception $e) {
          return $this->errorHandle($e,mensagemFinal("excluirAnexo"));
        }
      }
}
