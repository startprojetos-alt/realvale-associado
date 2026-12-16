<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;
use App\Event;
use App\Vehicle;
use App\PlanProduct;
use DB;

class EventsController extends Controller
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
    

   /**
   * rota de autentificação do usuário .
   *
   * @return \Illuminate\Http\Response
   */

  public function listar(Request $request){
    try {
        $includeSimple = $this->getInclude($request);
        $include = $this->getInclude($request,Event::class);
        $parametros = $this->getParametros($request);

        $user = $request->user();

        $query = Event::selectRaw(getCampos(Event::class,true));
        
        if (isset($parametros['vehicle_id'])) {
          $vehicle = Vehicle::find($parametros['vehicle_id']);
          $PlanProductId = $vehicle->planProducts()->pluck('plan_product_id')->toArray();
          $ProductIds = PlanProduct::whereIn('id',$PlanProductId)->get('product_id')->pluck('product_id')->all();
          $query->whereNull('product_id')->orWhereIn('product_id', $ProductIds);
        }

        $retorno = $query->where("status",'ativo')->get();
        if ($include) {
          $retorno->load($include);
        }

        return $this->getJsonApiResponse($retorno,$includeSimple);
    } catch (Exception $e) {
      return $this->errorHandle($e, mensagemFinal("proprioUsuario"));
    }
  }
}
