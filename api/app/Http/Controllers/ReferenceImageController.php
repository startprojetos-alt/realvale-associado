<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;
use App\ReferenceImage;

class ReferenceImageController extends Controller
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
  
          $include = $this->getInclude($request,ReferenceImage::class);
          $parametros = $this->getParametros($request);
  
  
          $query = ReferenceImage::selectRaw(getCampos(ReferenceImage::class,true));

          if (isset($parametros['event_id'])) {
            $query->where('event_id',$parametros['event_id']);
          }

          $query->where('status','ativo');

          if ($include) {
            $query->with($include);
          }
  
          $resultado = $query->get();
  
          return $this->getJsonApiResponse($resultado,$this->getInclude($request));
  
        } catch (Exception $e) {
          return $this->errorHandle($e, mensagemFinal("listarReferenceImage"));
        }
  
      }

}