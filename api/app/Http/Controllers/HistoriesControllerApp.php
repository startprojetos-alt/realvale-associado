<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\Controller;
use App\Mail\UserRecoverPassword;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;
use App\History;
use DB;

class HistoriesControllerApp extends Controller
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

  public function listar(Request $request){
    try {
        $includeSimple = $this->getInclude($request);
        $include = $this->getInclude($request,History::class);
        $parametros = $this->getParametros($request);

        $user = $request->user();

        $query = History::selectRaw(getCampos(History::class,true));

        // if ($parametros) {

        // }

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
      $include = $this->getInclude($request,History::class);
      $parametros = $this->getParametros($request);

      $user = $request->user();
      $history = History::findOrFail( (int) $id);

      if ($include) {
        $history->load($include);
      }

      return $this->getJsonApiResponse($history,$include);

    } catch (Exception $e) {
      return $this->errorHandle($e, mensagemFinal("proprioUsuario"));
    }
  }
}
