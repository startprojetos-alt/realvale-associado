<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;

use App\GlobalConfigs;
use App\Design;
use App\Vehicle;
use Sinesp\Sinesp;

class DesignsController extends Controller
{
  /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     * @param Response
     */

     public function __construct(Response $response)
    {
        $this->response = $response;
    }
    
      public function cotar(Request $request){
        try {
  
          // -*- visualizar os dados iniciais para a logica
          $include = $this->getInclude($request,Design::class); // busca o parametro include da requisição
          $parametros = $this->getParametros($request); // busca todos os outros parametros da requisição
          // $user = $request->user(); // busca os dados do usuario logado
          // -*- variaveis de controle
          // $unica = false;
          // -*- inicia a consulta

          $query = Vehicle::selectRaw(getCampos(Vehicle::class,true));
          $query->where("plate",$parametros['place']);
          $vehicle = $query->first();

          if(!$vehicle){
            $vehicle = new Vehicle();
            $vehicle->status = "iniciado";
            $vehicle->plate = $parametros['place'];
            $globalConfigs = GlobalConfigs::selectRaw(getCampos(GlobalConfigs::class,true))->first();
            $designQuery = Design::selectRaw(getCampos(Design::class,true));
            $include = $this->getInclude($request);
            $url = "https://api.placafipe.xyz/getplacafipe";

            $curl = curl_init();
            $data = "{\"placa\": \"{$parametros['place']}\",\"token\": \"{$globalConfigs->token}\"}";

            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($curl, CURLOPT_POST, 1);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
            
            $headers = array();
            $headers[] = 'Content-Type: application/json';
            curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

            $response = curl_exec($curl);
            $err = curl_error($curl);
            
            if($err){
              throw new Exception("backEnd.erro.price.invalidPlace",404);
            }

            curl_close($curl);

            $veiculo = json_decode($response);

            if(!isset($veiculo)){
                throw new Exception("backEnd.erro.price.apiInative",404);
            }
        
            if(!isset($veiculo->fipe[0])){
              throw new Exception("backEnd.erro.price.apiInative",404);
            }
            
            $designQuery->where("fipe",remove_pontuacao($veiculo->fipe[0]->codigo_fipe))->with("automaker");
            $design = $designQuery->first();

            $vehicle->automaker_id = $design->automaker_id;
            $vehicle->design_id = $design->id;
            $vehicle->value_fipe = format_float($veiculo->fipe[0]->valor);
            $vehicle->save();
          }else{
            if($vehicle->status != 'iniciado' ){
              throw new Exception("backEnd.erro.price.vehicleQuoted");
            }
          }

          $retorno = Vehicle::findOrFail( (int) $vehicle->id);
          $retorno->load(["design","automaker","user","user.address","user.prices","user.vehicles","user.vehicles.design","user.vehicles.automaker","user.vehicles.plan","user.vehicles.planProducts","plan"]);
          
          return $this->getJsonApiResponse($retorno,["design","automaker","user","user.prices","plan"]);
  
        } catch (Exception $e) {
          return $this->errorHandle($e, mensagemFinal("listarDesign"));
        }
  
      }
      
      public function listar(Request $request){
        try {

          // -*- visualizar os dados iniciais para a logica
          $include = $this->getInclude($request,Design::class); // busca o parametro include da requisição
          $parametros = $this->getParametros($request); // busca todos os outros parametros da requisição
          // $user = $request->user(); // busca os dados do usuario logado
          // -*- variaveis de controle
          // $unica = false;
          // -*- inicia a consulta
          $query = Design::selectRaw(getCampos(Design::class,true));

          if (isset($parametros['automaker_id'])) {
            $query->where('automaker_id',$parametros['automaker_id']);
          }
          
          $resultado = $query->get();
          

          if (isset($parametros['paginacao'])) {
            $meta = $this->criaPaginacao($query, $parametros, Design::class);
          }else{
              $meta = null;
          }

          return $this->getJsonApiResponse($resultado,$this->getInclude($request),$meta);

        } catch (Exception $e) {
          return $this->errorHandle($e, mensagemFinal("listarDesigns"));
        }

      }
}
