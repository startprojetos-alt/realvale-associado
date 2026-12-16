<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;
use App\ReferenceAudio;

class ReferencesAudiosController extends Controller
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
  
          $include = $this->getInclude($request,ReferenceAudio::class);
          $parametros = $this->getParametros($request);
  
  
          $query = ReferenceAudio::selectRaw(getCampos(ReferenceAudio::class,true));

          $query->where('status','ativo');

          if ($include) {
            $query->with($include);
          }
  
          if (isset($parametros['paginacao'])) {
              $meta = $this->criaPaginacao($query, $parametros, Leitura::class);
          }else{
              $meta = null;
          }
  
          $resultado = $query->get();
  
          return $this->getJsonApiResponse($resultado,$this->getInclude($request),$meta);
  
        } catch (Exception $e) {
          return $this->errorHandle($e, mensagemFinal("listarReferenceAudio"));
        }
  
      }

}