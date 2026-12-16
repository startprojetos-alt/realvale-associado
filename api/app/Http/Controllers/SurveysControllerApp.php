<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;

use App\Survey;
use App\Price;
use App\Vehicle;
use App\ImageSurvey;
use App\UserSurvey;

class SurveysControllerApp extends Controller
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
  
          $include = $this->getInclude($request,Survey::class);
          $parametros = $this->getParametros($request);
  
  
          $query = Survey::selectRaw(getCampos(Survey::class,true));

          if ($parametros) {
            if (isset($parametros['price_id'])) {
                $price = Price::find($parametros['price_id']);
                $Vehicle = Vehicle::where("user_id",$price->user_id)->orderBy("id","desc")->with(['design'])->first();
                $query->where("type",$Vehicle->design->type);
            }
            if (isset($parametros['type'])) {
              $query->where("type",$parametros['type']);
            }
            if (isset($parametros['active'])) {
                if($parametros['active'] == true){
                    $query->where("active",true);
                }else{
                    $query->where("active",false);
                }
            }
          }

          if ($include) {
            $query->with($include);
          }
  
        //   if (isset($parametros['pesquisa']) && isset($parametros['campos'])) {
        //     $formatacao = [
        //       "referencia" => function($valor) {
  
        //         if (strpos($valor, "/") === false) {
        //           return false;
        //         }
  
        //         return parse_ref($valor);
        //       },
        //       "valor" => format_pesquisa_float(),
        //     ];
  
        //     $this->pesquisaQuery($parametros, $query,Leitura::class,$formatacao);
        //   }
  
        //   if (isset($parametros['tipo']) && isset($parametros['campo'])) {
        //       $this->ordenaQuery($query, $parametros, Leitura::class);
        //   }
  
          if (isset($parametros['paginacao'])) {
              $meta = $this->criaPaginacao($query, $parametros, Survey::class);
          }else{
              $meta = null;
          }
          
          if (isset($parametros['unico'])) {
              $resultado = $query->first();
            }else{
              $resultado = $query->get();
          }

  
          return $this->getJsonApiResponse($resultado,$this->getInclude($request),$meta);
  
        } catch (Exception $e) {
          return $this->errorHandle($e, mensagemFinal("listarLeitura"));
        }
  
      }
    
      public function cadastrar(Request $request){
        try {
            $jsonApiRequest = new JsonApiRequestService($request);
            $attributes = $jsonApiRequest->getAttributes();
            $relacionamentos = $jsonApiRequest->getRelationships();
            $parametros = $this->getParametros($request);
            $include = $this->getInclude($request,Survey::class);
            $userRquest = $request->user();
            $dadosLog = [];
            $logRelacionamentos = [];
            // $userDB = $relacionamentos["user"]['data'];
            
            if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'])) {
              throw new Exception("backEnd.erro.user.notPermission");
            }
  
            $survey = new Survey();
            $survey->name =  $attributes['name'];
            $survey->image =  $attributes['image'];
            $survey->description =  $attributes['description'];
            $survey->type =  $attributes['type'];
            $survey->active =  true;

  
            if(!$survey->save()){
              return $this->invalidOperation("backEnd.erro.survey.salvar");
            }
            
            $resultado = Survey::findOrFail( (int) $survey->id);
  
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
            $include = $this->getInclude($request,Survey::class);
            $userRquest = $request->user();
            $dadosLog = [];
            $logRelacionamentos = [];
            // $userDB = $relacionamentos["user"]['data'];
            
            if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'])) {
              throw new Exception("backEnd.erro.user.notPermission");
            }
  
            $survey = Survey::find($id);
            $survey->name =  $attributes['name'];
            $survey->image =  $attributes['image'];
            $survey->description =  $attributes['description'];
  
            if(!$survey->save()){
              return $this->invalidOperation("backEnd.erro.survey.salvar");
            }
  
            $resultado = Survey::findOrFail( (int) $survey->id);
  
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
            $include = $this->getInclude($request,Survey::class);
            $userRequest = $request->user();
  
            if (!($userRequest->pegaPermissoes()['is_administrador'] || $userRequest->pegaPermissoes()['is_funcionario'])) {
                throw new Exception("backEnd.erro.user.notPermission");
            }
  
            $survey = Survey::findOrFail($id);
            $imageSurveys = ImageSurvey::where("survey_id",$survey->id)->get();
            $UserSurveys = UserSurvey::where("survey_id",$survey->id)->get();

            if ($imageSurveys) {
              foreach ($imageSurveys as $imageSurvey) {
                if (!$imageSurvey->delete()) {
                    return $this->invalidOperation("backEnd.erro.imageSurvey.delete");
                }
              }
            }

            if ($UserSurveys) {
              foreach ($UserSurveys as $UserSurvey) {
                if (!$UserSurvey->delete()) {
                    return $this->invalidOperation("backEnd.erro.UserSurvey.delete");
                }
              }
            }
  
            if (!$survey->delete()) {
                return $this->invalidOperation("backEnd.erro.survey.delete");
            }
            
            return $this->getJsonApiResponse([]);
        } catch (Exception $e) {
          return $this->errorHandle($e,mensagemFinal("excluirAnexo"));
        }
      }

      public function changeAtive(Request $request){
        try {
          $id = $request->get('id');
          $user = $request->user();
              
          if (!($user->pegaPermissoes()['is_administrador'] || $user->pegaPermissoes()['is_funcionario'])) {
            throw new Exception("backEnd.erro.user.notPermission");
          }

          $survey = Survey::find($id);
          $survey->active = !$survey->active;

          if(!$survey->save()){
            return $this->invalidOperation("backEnd.erro.survey.salvar");
          }

          return $this->getJsonApiResponse([]);
      
        } catch (Exception $e) {
          return $this->errorHandle($e, mensagemFinal("listarLeitura"));
      }

  }

}