<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;
use App\Product;
use DB;

class ProductsController extends Controller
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
        $include = $this->getInclude($request,Product::class);
        $parametros = $this->getParametros($request);

        $user = $request->user();

        $query = Product::selectRaw(getCampos(Product::class,true));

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
