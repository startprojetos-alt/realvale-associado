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

class SurveysController extends Controller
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
}