<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;
use App\Plan;
use App\PlanProduct;
use App\Vehicle;
use DB;

class PlansControllerApp extends Controller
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
  
          if (isset($parametros['paginacao'])) {
              $meta = $this->criaPaginacao($query, $parametros, Plan::class);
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
            $include = $this->getInclude($request,Plan::class);
            $userRquest = $request->user();
            $dadosLog = [];
            $logRelacionamentos = [];
            // $userDB = $relacionamentos["user"]['data'];
            
            if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'])) {
              throw new Exception("backEnd.erro.user.notPermission");
            }
  
            $plan = new Plan();
  
            $plan->name = $attributes['name'];
            $plan->type = $attributes['type'];
            $plan->status = $attributes['status'];
            $plan->additional_value = $attributes['additional_value'];
  
            if(!$plan->save()){
              return $this->invalidOperation("backEnd.erro.plan.salvar");
            }
            
            if(isset($relacionamentos["regionals"]['data'])){
              $regionalsRelationships = $relacionamentos['regionals']['data'];
  
              $regionalsIds = collect($regionalsRelationships)->pluck("id")->toArray();
      
              $plan->regionals()->attach($regionalsIds);
            }
  
            if(isset($relacionamentos["planProducts"]['data'])){
              foreach ($relacionamentos["planProducts"]['data'] as $planProduct) {
                $novoPlanProduct = new PlanProduct();

                $novoPlanProduct->format = $planProduct["attributes"]["format"];
                $novoPlanProduct->value = $planProduct["attributes"]["value"];
                $novoPlanProduct->optional = $planProduct["attributes"]["optional"];
                $novoPlanProduct->plan_id = $plan->id;
                $novoPlanProduct->product_id = $planProduct["relationships"]["product"]["data"]["id"];
                  
                if(!$novoPlanProduct->save()){
                  return $this->invalidOperation("backEnd.erro.planProduct.salvar");
                }
              }
            }
  
            $resultado = Plan::findOrFail( (int) $plan->id);
  
            if ($include) {
                $resultado->load($include);
            }
  
            return $this->getJsonApiResponse($resultado,$this->getInclude($request));
        } catch (Exception $e) {
          return $this->errorHandle($e,mensagemFinal("cadastrarNota"));
        }
      }

      public function visualizar(Request $request, $id){
        try {
          $includeSimple = $this->getInclude($request);
          $include = $this->getInclude($request,Plan::class);
          $parametros = $this->getParametros($request);
  
          $user = $request->user();

          if (!($user->pegaPermissoes()['is_administrador'] || $user->pegaPermissoes()['is_funcionario'])) {
            throw new Exception("backEnd.erro.user.notPermission");
          }

          $plan = Plan::findOrFail( (int) $id);
          
          if ($include) {
            $plan->load($include);
          }
          
          return $this->getJsonApiResponse($plan,$this->getInclude($request));
  
        } catch (Exception $e) {
          return $this->errorHandle($e, mensagemFinal("proprioUsuario"));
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
  
            $plan = Plan::find($id);
  
            $plan->name = $attributes['name'];
            $plan->type = $attributes['type'];
            $plan->status = $attributes['status'];
            $plan->additional_value = $attributes['additional_value'];
  
            if(!$plan->save()){
              return $this->invalidOperation("backEnd.erro.plan.salvar");
            }
            
            if(isset($relacionamentos["regionals"]['data'])){
              $plan->regionals()->detach();

              $regionalsRelationships = $relacionamentos['regionals']['data'];
  
              $regionalsIds = collect($regionalsRelationships)->pluck("id")->toArray();
      
              $plan->regionals()->attach($regionalsIds);
            }
  
            if(isset($relacionamentos["planProducts"]['data'])){

              $plan->load(['planProducts']);

              $planProducts  = $plan->planProducts->pluck('id')->toArray();
              
              $plansNovos    = array_column($relacionamentos["planProducts"]['data'], 'id');

              $plansExcluidos = array_diff($planProducts, $plansNovos);

              $planProductsExcluidosQuery = PlanProduct::whereIn('id',$plansExcluidos);
              $planProductsExcluidos = $planProductsExcluidosQuery->get();
              foreach ($planProductsExcluidos as $planProductExcluido) {
                $planProductExcluido->delete();
              }
              
              foreach ($relacionamentos["planProducts"]['data'] as $planProduct) {
                if($planProduct["id"]){
                  $novoPlanProduct = PlanProduct::find($planProduct["id"]);
                }else{
                  $novoPlanProduct = new PlanProduct();
                }

                $novoPlanProduct->format = $planProduct["attributes"]["format"];
                $novoPlanProduct->value = $planProduct["attributes"]["value"];
                $novoPlanProduct->optional = $planProduct["attributes"]["optional"];
                $novoPlanProduct->plan_id = $plan->id;
                $novoPlanProduct->product_id = $planProduct["relationships"]["product"]["data"]["id"];
                  
                if(!$novoPlanProduct->save()){
                  return $this->invalidOperation("backEnd.erro.planProduct.salvar");
                }
              }
            }
  
            $resultado = Plan::findOrFail( (int) $plan->id);
  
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
            $include = $this->getInclude($request,Plan::class);
            $userRequest = $request->user();
  
            if (!($userRequest->pegaPermissoes()['is_administrador'] || $userRequest->pegaPermissoes()['is_funcionario'])) {
                throw new Exception("backEnd.erro.user.notPermission");
            }
  
            $plan = Plan::findOrFail($id);
            if (isset($plan->regionals)) {
              $plan->regionals()->detach();
            }
            
            $planProducts = PlanProduct::where('plan_id',$plan->id)->get();
            foreach ($planProducts as $planProduct) {
              if(isset($planProduct->vehicles)){
                $planProduct->vehicles()->detach();
              }
              if(!$planProduct->delete()){
                return $this->invalidOperation("backEnd.erro.planProduct.delete");
              }
            }

            $vehicles = Vehicle::where('plan_id',$plan->id)->get();
            
            if (isset($vehicles)) {
              foreach ($vehicles as $vehicle) {
                $vehicle->plan_id = null;
                if(!$vehicle->save()){
                  return $this->invalidOperation("backEnd.erro.vehicle.edit");
                }
              }
            }

            if (!$plan->delete()) {
                return $this->invalidOperation("backEnd.erro.plan.delete");
            }
            
            return $this->getJsonApiResponse([]);
        } catch (Exception $e) {
          return $this->errorHandle($e,mensagemFinal("excluirAnexo"));
        }
      }
}