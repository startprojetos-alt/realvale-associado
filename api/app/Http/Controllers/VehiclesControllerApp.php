<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;

use App\Ticket;
use App\Vehicle;
use App\Design;
use App\Automaker;
use App\PlanProduct;
use App\Table;
use App\PriceTable;

use DB;

class VehiclesControllerApp extends Controller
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
          $includeSimple = $this->getInclude($request);
          $include = $this->getInclude($request,Vehicle::class);
          $parametros = $this->getParametros($request);

          $user = $request->user();
                     
          if (!($user->pegaPermissoes()['is_administrador'] || $user->pegaPermissoes()['is_funcionario'])) {
            throw new Exception("backEnd.erro.user.notPermission");
          }

          $query = Vehicle::selectRaw(getCampos(Vehicle::class,true));

          if ($parametros) {
            if (isset($parametros['associate_id'])) {
              $query->where("user_id",$parametros['associate_id']);
            }
            if (isset($parametros['ticket_id'])) {
              $ticket = Ticket::find($parametros['ticket_id']);
              
              $query->where("user_id",$ticket->associate_id);
            }
            if (isset($parametros['paraBoletos'])) {
              // $ticket->whereDate('due_date', '>=', $variaveis['dataVencimentoInicial']);
              // $vehiclesTicket = Ticket::whereIn('type',['adesao','mensalidade'])->whereDate('due_date',">=",date("Y-m-d"))->whereDate('due_date',"<=",date("Y-m-d",strtotime('+1 month')))->get('vehicle_id')->pluck('vehicle_id')->all();
              $vehiclesTicket = Ticket::whereIn('type',['mensalidade'])->whereDate('due_date',">=",date("Y-m-d"))->whereDate('due_date',"<=",date("Y-m-d",strtotime('+1 month')))->get('vehicle_id')->pluck('vehicle_id')->all();
              $query->whereNotIn('id',$vehiclesTicket);
            }
          }

          $retorno = $query->get();
          if ($include) {
            if ($parametros) {
              if (isset($parametros['valor'])) {
                if(!in_array('plan',$include)){
                  array_push($include,'plan');
                }
    
                if(!in_array('planProducts',$include)){
                  array_push($include,'planProducts');
                }
              }
            }

            $retorno->load($include);
          }else{
            $novosIncludes = ['plan','planProducts'];
            if ($parametros) {
              if (isset($parametros['valor'])) {
                $retorno->load($novosIncludes);
              }
            }

          }

          if ($parametros) {
            if (isset($parametros['valor'])) {
              foreach ($retorno as $veiculo) {
                $value = 0;
                $valorBase = 0;

                $planProducts = $veiculo->planProducts;
                $plan = $veiculo->plan;

                $tableQuery = Table::selectRaw(getCampos(Table::class,true));

                $PricesRegionals = DB::table('price_table_regional')->where("regional_id",$veiculo->regional_id)->get('price_table_id')->pluck('price_table_id')->all();
                $priceTableDesigns = DB::table('price_table_designs')->where("design_id",$veiculo->design_id)->get('price_table_id')->pluck('price_table_id')->all();
                $priceTableId = array_not_unique(array_merge($PricesRegionals, $priceTableDesigns));
                $priceTable = PriceTable::whereIn("id",$priceTableId)->where('driver',(($veiculo->mode_use == "empresa") ? true : false))->get('id')->pluck('id')->all();
  
                if($priceTableId){
                  $tableQuery->where("start_range", "<=", $veiculo->value_fipe)->where("end_range",">=",$veiculo->value_fipe)->whereIn("price_table_id",$priceTable);
                  $table = $tableQuery->first(); 
                  if ($table->type_monthly == 'porcentagem') {
                    $valorBase = ($veiculo->value_fipe / 100) * $table->value_monthly;
                  } else {
                    $valorBase = $table->value_monthly;
                  }

                  if ($valorBase < $table->minimum_monthly) {
                    $valorBase = $table->minimum_monthly;
                  }
  
                  $PlanValor = $valorBase + $plan->additional_value;
  
                  foreach ($planProducts as $element) {
                    $valorPlano = 0;
                    if ($element->format == 'porcentagem') {
                      $valorPlano = ($element->value * $PlanValor) / 100;
                    } else {
                      $valorPlano = $element->value;
                    }
              
                    $value = $value + $valorPlano;
                  }

                  if($table->use_tracker){
                    $value = $value + $table->tracker_value;
                  }

                  $veiculo->valor = $value;
                }else{
                  $veiculo->valor = 0;
                  // throw new Exception("backEnd.erro.vehicle.notFold");
                }
              }
            }
          }
          // print_r($retorno);
          return $this->getJsonApiResponse($retorno,$includeSimple);
      } catch (Exception $e) {
        return $this->errorHandle($e, mensagemFinal("proprioUsuario"));
      }
    }
      
    public function listarPlanProducts(Request $request){
      try {
          $includeSimple = $this->getInclude($request);
          $include = $this->getInclude($request,PlanProduct::class);
          $parametros = $this->getParametros($request);

          $user = $request->user();
                     
          if (!($user->pegaPermissoes()['is_administrador'] || $user->pegaPermissoes()['is_funcionario'])) {
            throw new Exception("backEnd.erro.user.notPermission");
          }

          $query = PlanProduct::selectRaw(getCampos(PlanProduct::class,true));

          if ($parametros['vehicle_id']) {
            $planProductsIds = DB::table('vehicle_plan_product')->where("vehicle_id",$parametros['vehicle_id'])->get('plan_product_id')->pluck('plan_product_id')->all();
            $query->whereIn('id',$planProductsIds);
          }

          $retorno = $query->get();
          if ($include) {
            $retorno->load($include);
          }

          return $this->getJsonApiResponse($retorno,$includeSimple);
      } catch (Exception $e) {
        return $this->errorHandle($e, mensagemFinal("proprioUsuario"));
      }
    }

    public function visualizarPlanProducts(Request $request, $id){
      try {
        $includeSimple = $this->getInclude($request);
        $include = $this->getInclude($request,PlanProduct::class);
        $parametros = $this->getParametros($request);

        $user = $request->user();
        $shipmentConect = PlanProduct::findOrFail( (int) $id);

        if ($include) {
          $shipmentConect->load($include);
        }

        return $this->getJsonApiResponse($shipmentConect,$include);

      } catch (Exception $e) {
        return $this->errorHandle($e, mensagemFinal("proprioUsuario"));
      }
    }

    public function relatorio(Request $request){
      $usuario = $request->user();
      $post = $request->json();
      $parametros = $this->getParametros($request);
      $includes = ['user','user.address','user.address.state','user.address.city','automaker','design','regional','plan'];
              
      if (!($usuario->pegaPermissoes()['is_administrador'] || $usuario->pegaPermissoes()['is_funcionario'])) {
        throw new Exception("backEnd.erro.user.notPermission");
      }

      $variaveis = $post->get('variaveis');
      // $tabelasSelecionadas = $post->get('tabelasSelecionadas');
      $statusSelecionados = $post->get('statusSelecionados');
      $regionaisSelecionadas = $post->get('regionaisSelecionadas');
      // print_r($tabelasSelecionadas);
      // print_r($statusSelecionados);
      // print_r($regionaisSelecionadas);


      $vehicle = Vehicle::selectRaw(getCampos(Vehicle::class,true));

      if (isset($variaveis['name'])) {
        $vehicle->whereRelation('user', 'name', 'LIKE', '%'. $variaveis['name'] .'%');
      }
      
      if (isset($variaveis['documento'])) {
        $vehicle->whereRelation('user', 'document', 'LIKE', '%'. $variaveis['documento'] .'%');
      }
      
      if (isset($variaveis['dataNascimentoInicial'])) {
        $vehicle->whereRelation('user', 'birth_date', '>=', $variaveis['dataNascimentoInicial']);
      }
      
      if (isset($variaveis['dataNascimentoFinal'])) {
        $vehicle->whereRelation('user', 'birth_date', '<=', $variaveis['dataNascimentoFinal']);
      }
      
      if (isset($variaveis['state'])) {
        $vehicle->whereRelation('user.address.state', 'name', 'LIKE', '%'. $variaveis['state'] .'%');
      }
      
      if (isset($variaveis['city'])) {
        $vehicle->whereRelation('user.address.city', 'name', 'LIKE', '%'. $variaveis['city'] .'%');
      }
      
      if (isset($variaveis['address'])) {
        $vehicle->whereRelation('user.address', 'address', 'LIKE', '%'. $variaveis['address'] .'%');
      }
      
      if (isset($variaveis['district'])) {
        $vehicle->whereRelation('user.address', 'district', 'LIKE', '%'. $variaveis['district'] .'%');
      }
      
      if (isset($variaveis['number'])) {
        $vehicle->whereRelation('user.address', 'number', 'LIKE', '%'. $variaveis['number'] .'%');
      }
      
      if (isset($variaveis['telephone'])) {
        $vehicle->whereRelation('user', 'telephone', 'LIKE', '%'. $variaveis['telephone'] .'%');
      }
      
      if (isset($variaveis['email'])) {
        $vehicle->whereRelation('user', 'email', 'LIKE', '%'. $variaveis['email'] .'%');
      }
      

      if (isset($variaveis['placa'])) {
        $vehicle->where('plate', 'LIKE', '%'. $variaveis['placa'] .'%');
      }
      
      if (isset($variaveis['chassi'])) {
        $vehicle->where('chassi', 'LIKE', '%'. $variaveis['chassi'] .'%');
      }
      
      if (isset($variaveis['marca'])) {
        $vehicle->whereRelation('design', 'name', 'LIKE', '%'. $variaveis['marca']['name'] .'%');
      }
      
      if (isset($variaveis['modelo'])) {
        $vehicle->whereRelation('automaker', 'name', 'LIKE', '%'. $variaveis['modelo']['name'] .'%');
      }
      
      if (isset($variaveis['ano'])) {
        $vehicle->where('year', $variaveis['ano']);
      }
      
      if (isset($variaveis['modoUso'])) {
        $vehicle->where('mode_use', $variaveis['modoUso']);
      }
      
      if (isset($variaveis['fipeInicial'])) {
        $vehicle->where('value_fipe', '>=', $variaveis['fipeInicial']);
      }
      
      if (isset($variaveis['fipeFinal'])) {
        $vehicle->where('value_fipe', '<=', $variaveis['fipeFinal']);
      }

      // if($tabelasSelecionadas){
      //   $asssociados->whereIn('regional_id', $tabelasSelecionadas);
      // }

      if(count($statusSelecionados) != 0){
        $vehicle->whereIn('status', $statusSelecionados);
      }

      if(count($regionaisSelecionadas) != 0){
        $vehicle->whereIn('regional_id', $regionaisSelecionadas);
      }
  
      $resultado = $vehicle->get();
      
      $resultado->load($includes);

      return $this->getJsonApiResponse($resultado,$includes);
  
    }





}
