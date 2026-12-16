<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;

use App\Permission;

class PermissionsControllerApp extends Controller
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

            $include = $this->getInclude($request,Permission::class);
            $parametros = $this->getParametros($request);
            $userRquest = $request->user();


            $query = Permission::selectRaw(getCampos(Permission::class,true));
           
            $valido = false;
            foreach ($userRquest->permissions as $permission) {
                if($permission->type == 'administrador' || $permission->type == 'funcionario'){
                    $valido = true;
                }
            }

            if (!$valido) {
                throw new Exception("backEnd.erro.solicitation.notPermission",404);
            }   

            if ($include) {
                $query->with($include);
            }

            if (isset($parametros['paginacao'])) {
                $meta = $this->criaPaginacao($query, $parametros, Permission::class);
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