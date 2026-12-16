<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;

use App\Address;
use App\State;
use App\City;




class AddressesController extends Controller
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

    public function visualizar(Request $request, $id){
        try {
    
          $parametros = $this->getParametros($request);
          $include = $this->getInclude($request);
    
          $resultado = Address::findOrFail( (int) $id);
    
          if ($include) {
            $resultado->load($include);
          }
    
          if (!$resultado) {
            return $this->invalidOperation("backEnd.erro.address.ausente");
          }
    
          return $this->getJsonApiResponse($resultado,$this->getInclude($request));
    
        } catch (Exception $e) {
          return $this->errorHandle($e, mensagemFinal("visualizarAddress"));
        }
      }

    public function addressCep(Request $request){
        try {
          $parametros = $this->getParametros($request); // busca todos os outros parametros da requisição
          
          $url = 'https://viacep.com.br/ws/' . $parametros['cep'] . '/json/';
          try {
            $curl = curl_init();
            $optArray = array(
              CURLOPT_URL => $url,
              CURLOPT_RETURNTRANSFER => true
            );
            curl_setopt_array($curl, $optArray);
            $retornoBase = curl_exec($curl);
            $error = curl_error($curl);
          } catch (\Exception $e) {
            echo $e->getMessage();
          }
          curl_close($curl);
          $item = json_decode($retornoBase);
          if (!$item) {
            throw new Exception("backEnd.erro.cep.unset");
          }

          $State = State::where("UF",$item->uf)->first();
          $City = City::where("ibge",$item->ibge)->first();
          
          $address = new Address;
          $address->cep = $parametros['cep'];
          $address->address = $item->logradouro;
          $address->district = $item->bairro;
          $address->state_id = $State->id; 
          $address->city_id = $City->id; 

          if (!$address->save()) {
            throw new Exception("backEnd.erro.address.save");
          }

          $resultado = Address::find($address->id);
    
          if (!$resultado) {
            return $this->invalidOperation("backEnd.erro.address.ausente");
          }
          
          $resultado->load(["state","city"]);
    
          return $this->getJsonApiResponse($resultado,$this->getInclude($request));
    
        } catch (Exception $e) {
          return $this->errorHandle($e, mensagemFinal("addressCep"));
        }
      }
}