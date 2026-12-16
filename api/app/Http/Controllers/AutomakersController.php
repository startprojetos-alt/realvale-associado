<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;

use App\Automaker;

class AutomakersController extends Controller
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
          $include = $this->getInclude($request,Automaker::class); // busca o parametro include da requisição
          $parametros = $this->getParametros($request); // busca todos os outros parametros da requisição
          // $user = $request->user(); // busca os dados do usuario logado
          // -*- variaveis de controle
          // $unica = false;
          // -*- inicia a consulta
          $query = Automaker::selectRaw(getCampos(Automaker::class,true));

          $resultado = $query->get();

          if (isset($parametros['paginacao'])) {
            $meta = $this->criaPaginacao($query, $parametros, Automaker::class);
          }else{
              $meta = null;
          }

          return $this->getJsonApiResponse($resultado,$this->getInclude($request),$meta);
  
        } catch (Exception $e) {
          return $this->errorHandle($e, mensagemFinal("listarAutomaker"));
        }
  
      }
}
