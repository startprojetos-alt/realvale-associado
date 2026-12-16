<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;

use App\Balance;

class BalancesControllerApp extends Controller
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

            $include = $this->getInclude($request,Balance::class);
            $parametros = $this->getParametros($request);
            $userRquest = $request->user();


            $query = Balance::selectRaw(getCampos(Balance::class,true));

            if (isset($parametros['me'])) {
                $query->where('user_id',$userRquest->id);
            }else{
                // $userRquest->permissions
            }
            
            if(isset($parametros['status'])){
                $query->where('status',$parametros['status']);
            };

            if ($include) {
            $query->with($include);
            }

            if (isset($parametros['paginacao'])) {
                $meta = $this->criaPaginacao($query, $parametros, Balance::class);
            }else{
                $meta = null;
            }

            $resultado = $query->get();

            return $this->getJsonApiResponse($resultado,$this->getInclude($request),$meta);

        } catch (Exception $e) {
            return $this->errorHandle($e, mensagemFinal("listarPlan"));
        }

    }
   
}