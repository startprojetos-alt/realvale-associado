<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;

use App\Bank;

class BanksControllerApp extends Controller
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

            $include = $this->getInclude($request,Bank::class);
            $parametros = $this->getParametros($request);
            $userRquest = $request->user();


            $query = Bank::selectRaw(getCampos(Bank::class,true));

            if ($include) {
                $query->with($include);
            }

            if (isset($parametros['paginacao'])) {
                $meta = $this->criaPaginacao($query, $parametros, Bank::class);
            }else{
                $meta = null;
            }

            $resultado = $query->get();

            return $this->getJsonApiResponse($resultado,$this->getInclude($request),$meta);

        } catch (Exception $e) {
            return $this->errorHandle($e, mensagemFinal("listarPlan"));
        }

    }
         
    public function visualizar(Request $request, $id){
        try {
          $includeSimple = $this->getInclude($request);
          $include = $this->getInclude($request,Bank::class);
          $parametros = $this->getParametros($request);
  
          $user = $request->user();
          $bank = Bank::findOrFail( (int) $id);
          
          if ($include) {
            $bank->load($include);
          }
  
          return $this->getJsonApiResponse($bank,$this->getInclude($request));
  
        } catch (Exception $e) {
          return $this->errorHandle($e, mensagemFinal("proprioUsuario"));
        }
      }
}