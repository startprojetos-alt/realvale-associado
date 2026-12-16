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
use App\Design;
use App\Automaker;

class VehiclesController extends Controller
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

    public function cotacao(Request $request){
        try {
    
          $parametros = $this->getParametros($request);
          $include = $this->getInclude($request,Vehicle::class);
          $url = "https://consulta-fipe-pela-placa.p.rapidapi.com/fipe/" . $parametros['place'];

          try {
            $curl = curl_init();

            curl_setopt_array($curl, [
              CURLOPT_URL => $url,
              CURLOPT_RETURNTRANSFER => true,
              CURLOPT_FOLLOWLOCATION => true,
              CURLOPT_ENCODING => "",
              CURLOPT_MAXREDIRS => 10,
              CURLOPT_TIMEOUT => 30,
              CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
              CURLOPT_CUSTOMREQUEST => "GET",
              CURLOPT_HTTPHEADER => [
                "X-RapidAPI-Host: consulta-fipe-pela-placa.p.rapidapi.com",
                "X-RapidAPI-Key: 503035510dmsh723eb63d614f118p1b620ajsnbcdeca1f7f27"
              ],
            ]);
            
            $response = curl_exec($curl);
            $err = curl_error($curl);

          } catch (\Exception $e) {
              echo $e->getMessage();
          }
          curl_close($curl);

          if($err){
              throw new Exception("backEnd.erro.price.invalidPlace",404);
          }

          $veiculo = json_decode($response);

          if(!$veiculo){
              throw new Exception("backEnd.erro.price.apiInative",404);
          }

          $design = Design::where("fipe",remove_pontuacao($veiculo->fipe))->first();
          $automaker = Automaker::find($design->automaker_id);
          $resultado = new Vehicle(array(
            "plate" => $parametros['place'],
            "value_fipe" => format_float($veiculo->valor),
            "design_id" => $design->id, 
            "automaker_id" => $automaker->id,
            "design" => $design, 
            "automaker" => $automaker
          ));
          return $this->getJsonApiResponse($resultado,["design","automaker"]);
        } catch (Exception $e) {
          return $this->errorHandle($e, mensagemFinal("geraCotacao"));
        }
      }
      
    public function listar(Request $request){
      try {
          $includeSimple = $this->getInclude($request);
          $include = $this->getInclude($request,Vehicle::class);
          $parametros = $this->getParametros($request);

          $user = $request->user();

          $query = Vehicle::selectRaw(getCampos(Vehicle::class,true));

          if ($parametros) {
            if (isset($parametros['me'])) {
              $query->where("user_id",$user->id);
            }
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

    public function visualizar(Request $request, $id){
      try {
        $includeSimple = $this->getInclude($request);
        $include = $this->getInclude($request,Vehicle::class);
        $parametros = $this->getParametros($request);

        $user = $request->user();
        $vehicle = Vehicle::findOrFail( (int) $id);

        if ($vehicle->user_id != $user->id) {
          throw new Exception("backEnd.erro.vehicle.notAutorize");
        }

        if ($include) {
          $vehicle->load($include);
        }

        return $this->getJsonApiResponse($vehicle,$include);

      } catch (Exception $e) {
        return $this->errorHandle($e, mensagemFinal("proprioUsuario"));
      }
    }






}
