<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;
use App\Vehicle;
use App\Plan;
use App\Price;
use DB;

class PlansController extends Controller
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
  
          $include = $this->getInclude($request,Plan::class);
          $parametros = $this->getParametros($request);
  
  
          $query = Plan::selectRaw(getCampos(Plan::class,true));

          if ($parametros) {
            if (isset($parametros['ativo'])) {
              $query->where('status','ativo');
            }
            
            if (isset($parametros['type'])) {
              $query->where('type',$parametros['type']);
            }
            
            if(isset($parametros['price_id'])){
              $price = Price::find($parametros['price_id'])->load(["user","user.vehicles","user.vehicles.design"]);
              $query->where('type',$price->user->vehicles[0]->design->type);
            }
            
            if(isset($parametros['vehicle_id'])){
              $vehicle = Vehicle::find($parametros['vehicle_id'])->load(["design"]);
              $query->where('type',$vehicle->design->type);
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
              $meta = $this->criaPaginacao($query, $parametros, Leitura::class);
          }else{
              $meta = null;
          }
  
          $resultado = $query->get();
  
          return $this->getJsonApiResponse($resultado,$this->getInclude($request),$meta);
  
        } catch (Exception $e) {
          return $this->errorHandle($e, mensagemFinal("listarPlan"));
        }
  
      }
      
    public function atualizarPlano(Request $request,$id) {
      try {
        $usuario = $request->user();
        $post = $request->json();
        $parametros = $this->getParametros($request);
          // $jsonApiRequest = new JsonApiRequestService($request);
          // $attributes = $jsonApiRequest->getAttributes();
          // $relacionamentos = $jsonApiRequest->getRelationships();
          // $parametros = $this->getParametros($request);
          // $include = $this->getInclude($request,Price::class);
          // $dadosLog = [];
          // $logRelacionamentos = [];
          $vehicle = Vehicle::findOrFail($id);
          
          if($vehicle->user_id != $usuario->id){
            throw new Exception("backEnd.erro.plan.notVehicle");
          }

          if(!$post->get('plano')){
            throw new Exception("backEnd.erro.plan.notPlan");
          }

          if(!$post->get('itens')){
            throw new Exception("backEnd.erro.plan.notItens");
          }

          // $plan = Plan::findOrFail($post->get('plano'));
          $vehicle->plan_id = $post->get('plano');
          // print_r($post);
          // print_r($include);

          $atuaisPlansProductsIds = $vehicle->planProducts->pluck('id')->toArray();
          $vehicle->planProducts()->detach($atuaisPlansProductsIds);
          $vehicle->planProducts()->attach($post->get('itens'));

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
  
          if (!$vehicle->save()) {
            throw new Exception("backEnd.erro.plan.vehicleNotSave");
          }

          $resultado = Vehicle::findOrFail($vehicle->id);

          return $this->getJsonApiResponse($resultado,$this->getInclude($request));
  
        } catch (Exception $e) {
          return $this->errorHandle($e, mensagemFinal("atualizarPlano"));
        }
  
    }


}