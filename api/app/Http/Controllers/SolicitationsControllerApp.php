<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;

use App\Solicitation;
use App\Balance;

class SolicitationsControllerApp extends Controller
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

            $include = $this->getInclude($request,Solicitation::class);
            $parametros = $this->getParametros($request);
            $userRquest = $request->user();


            $query = Solicitation::selectRaw(getCampos(Solicitation::class,true));

            if (isset($parametros['me'])) {
                $query->where('user_id',$userRquest->id);
            }else{
                $valido = false;
                foreach ($userRquest->permissions as $permission) {
                    if($permission->type == 'administrador' || $permission->type == 'funcionario'){
                        $valido = true;
                    }
                }

                if (!$valido) {
                    throw new Exception("backEnd.erro.solicitation.notPermission",404);
                }   
            }
            if (isset($parametros['status'])) {
                $query->where('status',$parametros['status']);
            }
            if ($include) {
            $query->with($include);
            }

            if (isset($parametros['paginacao'])) {
                $meta = $this->criaPaginacao($query, $parametros, Solicitation::class);
            }else{
                $meta = null;
            }

            $resultado = $query->get();

            return $this->getJsonApiResponse($resultado,$this->getInclude($request),$meta);

        } catch (Exception $e) {
            return $this->errorHandle($e, mensagemFinal("listarPlan"));
        }

    }
          
    public function visualizar(Request $request, $id){
        try {
          $includeSimple = $this->getInclude($request);
          $include = $this->getInclude($request,Solicitation::class);
          $parametros = $this->getParametros($request);
  
          $solicitation = Solicitation::findOrFail( (int) $id);
  
          if ($include) {
            $solicitation->load($include);
          }
  
          return $this->getJsonApiResponse($solicitation,$this->getInclude($request));
        } catch (Exception $e) {
          return $this->errorHandle($e, mensagemFinal("solicitation"));
        }
    }
                    
    public function editar(Request $request,$id){
        try {
            $jsonApiRequest = new JsonApiRequestService($request);
            $attributes = $jsonApiRequest->getAttributes();
            $relacionamentos = $jsonApiRequest->getRelationships();
            $parametros = $this->getParametros($request);
            $include = $this->getInclude($request,Solicitation::class);
            $userRquest = $request->user();
            $dadosLog = [];
            $logRelacionamentos = [];
            // $userDB = $relacionamentos["user"]['data'];
            
            if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'])) {
              throw new Exception("backEnd.erro.user.notPermission");
            }
  
            $solicitation = Solicitation::find($id);
            $solicitation->status =  $attributes['status'];
  
            if(!$solicitation->save()){
              return $this->invalidOperation("backEnd.erro.solicitation.salvar");
            }
  
            $resultado = Solicitation::findOrFail( (int) $solicitation->id);
  
            if ($include) {
                $resultado->load($include);
            }
  
            return $this->getJsonApiResponse($resultado,$this->getInclude($request));
        } catch (Exception $e) {
          return $this->errorHandle($e,mensagemFinal("cadastrarNota"));
        }
    }
      
    public function cadastrar(Request $request){
        try {
            $jsonApiRequest = new JsonApiRequestService($request);
            $attributes = $jsonApiRequest->getAttributes();
            $relacionamentos = $jsonApiRequest->getRelationships();
            $parametros = $this->getParametros($request);
            $include = $this->getInclude($request,Solicitation::class);
            $userRquest = $request->user();
            $dadosLog = [];
            $logRelacionamentos = [];
            // $userDB = $relacionamentos["user"]['data'];

            $solicitation = new Solicitation();

            $balance = Balance::where('status','liberando')->where('user_id',$userRquest->id)->pluck('value')->sum();
            $solicitationValue = Solicitation::where('user_id',$userRquest->id)->pluck('value')->sum();
            
            if(($balance - $solicitationValue - $attributes['value']) < 0){
              throw new Exception("backEnd.erro.solicitation.invalidValue");
            }

            $solicitation->status = 'solicitado';
            $solicitation->value = $attributes['value'];
            $solicitation->user_id = $userRquest->id; 
            $solicitation->account_id = $relacionamentos["account"]['data']["id"];

            if(!$solicitation->save()){
                return $this->invalidOperation("backEnd.erro.solicitation.salvar");
            }

            $resultado = Solicitation::findOrFail( (int) $solicitation->id);

            if ($include) {
                $resultado->load($include);
            }

            return $this->getJsonApiResponse($resultado,$this->getInclude($request));
        } catch (Exception $e) {
          return $this->errorHandle($e,mensagemFinal("cadastrarNota"));
        }
      }

}