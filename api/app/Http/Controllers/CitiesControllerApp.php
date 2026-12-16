<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;

use App\City;

class CitiesControllerApp extends Controller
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
  
          // -*- visualizar os dados iniciais para a logica
          $include = $this->getInclude($request,City::class); // busca o parametro include da requisição
          $parametros = $this->getParametros($request); // busca todos os outros parametros da requisição
          // $user = $request->user(); // busca os dados do usuario logado
          // -*- variaveis de controle
          // $unica = false;
          // -*- inicia a consulta
          $query = City::selectRaw(getCampos(City::class,true));

          if (isset($parametros['ibge'])) {
            $query->where("ibge",$parametros['ibge']);
          }

          if (isset($parametros['state_id'])) {
            $query->where("state_id",$parametros['state_id']);
          }
          
          if (isset($parametros['unico'])) {
            $resultado = $query->first();
          }else{
            $resultado = $query->get();
          }

          if (isset($parametros['paginacao'])) {
            $meta = $this->criaPaginacao($query, $parametros, City::class);
          }else{
              $meta = null;
          }

          return $this->getJsonApiResponse($resultado,$this->getInclude($request),$meta);
  
        } catch (Exception $e) {
          return $this->errorHandle($e, mensagemFinal("listarCity"));
        }
  
      }

      public function visualizar(Request $request, $id){
        try {
    
          $parametros = $this->getParametros($request);
          $include = $this->getInclude($request);
    
          $resultado = City::findOrFail( (int) $id);
    
          if ($include) {
            $resultado->load($include);
          }
    
          if (!$resultado) {
            return $this->invalidOperation("backEnd.erro.city.ausente");
          }
          
          return $this->getJsonApiResponse($resultado,$this->getInclude($request));
        } catch (Exception $e) {
          return $this->errorHandle($e, mensagemFinal("visualizarCity"));
        }
      }
}
