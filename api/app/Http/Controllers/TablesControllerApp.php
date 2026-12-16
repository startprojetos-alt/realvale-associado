<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;
use App\Table;
use App\Price;
use App\PriceTable;
use App\Vehicle;
use DB;

class TablesControllerApp extends Controller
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
  
          $include = $this->getInclude($request,Table::class);
          $parametros = $this->getParametros($request);
  
  
          $query = Table::selectRaw(getCampos(Table::class,true));
          // design_id=2897&mode_use=pessoal&regional_id=1&unico=true&value_fipe=66316
          if ($parametros) {
            if (isset($parametros['price_id'])) {
                $price = Price::find($parametros['price_id'])->load(["vehicle"]);
                $Vehicle = Vehicle::find($price->vehicle_id);
                $PricesRegionals = DB::table('price_table_regional')->where("regional_id",$Vehicle->regional_id)->get('price_table_id')->pluck('price_table_id')->all();
                $priceTableDesigns = DB::table('price_table_designs')->where("design_id",$Vehicle->design_id)->get('price_table_id')->pluck('price_table_id')->all();
                $priceTableId = array_not_unique(array_merge($PricesRegionals, $priceTableDesigns));
                $priceTable = PriceTable::whereIn("id",$priceTableId)->where('driver',(($Vehicle->mode_use == "empresa") ? true : false))->get('id')->pluck('id')->all();
                // where('driver',(($price->user->vehicles[0]->mode_use == "empresa") ? true : false))->
                if($priceTable){
                  $query->where("start_range", "<=", $price->vehicle->value_fipe)->where("end_range",">=",$price->vehicle->value_fipe)->whereIn("price_table_id",$priceTable)->get();
                }else{
                  throw new Exception("backEnd.erro.vehicle.notFold");
                }
            }
            if (isset($parametros['vehicle_id'])) {
              $vehicle = Vehicle::find($parametros['vehicle_id']);
              $PricesRegionals = DB::table('price_table_regional')->where("regional_id",$vehicle->regional_id)->get('price_table_id')->pluck('price_table_id')->all();
              $priceTableDesigns = DB::table('price_table_designs')->where("design_id",$vehicle->design_id)->get('price_table_id')->pluck('price_table_id')->all();
              $priceTableId = array_not_unique(array_merge($PricesRegionals, $priceTableDesigns));
              $priceTable = PriceTable::whereIn("id",$priceTableId)->where('driver',(($vehicle->mode_use == "empresa") ? true : false))->get('id')->pluck('id')->all();

              if($priceTableId){
                $query->where("start_range", "<=", $vehicle->value_fipe)->where("end_range",">=",$vehicle->value_fipe)->whereIn("price_table_id",$priceTable)->get();
              }else{
                throw new Exception("backEnd.erro.vehicle.notFold");
              }
            }
            if (isset($parametros['regional_id']) && isset($parametros['design_id']) && isset($parametros['mode_use']) && isset($parametros['value_fipe'])) {
              $PricesRegionals = DB::table('price_table_regional')->where("regional_id",$parametros['regional_id'])->get('price_table_id')->pluck('price_table_id')->all();
              $priceTableDesigns = DB::table('price_table_designs')->where("design_id",$parametros['design_id'])->get('price_table_id')->pluck('price_table_id')->all();
              $priceTableId = array_not_unique(array_merge($PricesRegionals, $priceTableDesigns));
              $priceTable = PriceTable::whereIn("id",$priceTableId)->where('driver',(($parametros['mode_use'] == "empresa") ? true : false))->get('id')->pluck('id')->all();

              if($priceTableId){
                $query->where("start_range", "<=", $parametros['value_fipe'])->where("end_range",">=",$parametros['value_fipe'])->whereIn("price_table_id",$priceTable)->get();
              }else{
                throw new Exception("backEnd.erro.vehicle.notFold");
              }
            }
          }

          if ($include) {
            $query->with($include);
          }
  
          if (isset($parametros['paginacao'])) {
              $meta = $this->criaPaginacao($query, $parametros, Table::class);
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
      
    public function visualizar(Request $request, $id){
      try {
        $includeSimple = $this->getInclude($request);
        $include = $this->getInclude($request,Table::class);
        $parametros = $this->getParametros($request);

        $user = $request->user();
        $table = Table::findOrFail( (int) $id);
        
        if ($include) {
          $table->load($include);
        }

        return $this->getJsonApiResponse($table,$this->getInclude($request));
      } catch (Exception $e) {
        return $this->errorHandle($e, mensagemFinal("proprioUsuario"));
      }
    }

}