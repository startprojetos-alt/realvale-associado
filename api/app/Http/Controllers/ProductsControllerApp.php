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
use App\Event;
use App\Expense;
use App\PlanProduct;

class ProductsControllerApp extends Controller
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

    public function visualizar(Request $request, $id){
      try {
        $includeSimple = $this->getInclude($request);
        $include = $this->getInclude($request,Product::class);
        $parametros = $this->getParametros($request);

        $user = $request->user();
        $product = Product::findOrFail( (int) $id);
        
        if ($include) {
          $product->load($include);
        }

        return $this->getJsonApiResponse($product,$this->getInclude($request));

      } catch (Exception $e) {
        return $this->errorHandle($e, mensagemFinal("proprioUsuario"));
      }
    }
          
    public function listar(Request $request){
      try {

        // -*- visualizar os dados iniciais para a logica
        $include = $this->getInclude($request,Product::class); // busca o parametro include da requisição
        $parametros = $this->getParametros($request); // busca todos os outros parametros da requisição
        // $user = $request->user(); // busca os dados do usuario logado
        // -*- variaveis de controle
        // $unica = false;
        // -*- inicia a consulta
        $query = Product::selectRaw(getCampos(Product::class,true));

        $resultado = $query->get();

        if (isset($parametros['paginacao'])) {
          $meta = $this->criaPaginacao($query, $parametros, Product::class);
        }else{
            $meta = null;
        }
        
        // if ($include) {
        //   $product->load($include);
        // }
        
        return $this->getJsonApiResponse($resultado,$this->getInclude($request),$meta);

      } catch (Exception $e) {
        return $this->errorHandle($e, mensagemFinal("listarProduct"));
      }

    }

    public function cadastrar(Request $request){
      try {
          $jsonApiRequest = new JsonApiRequestService($request);
          $attributes = $jsonApiRequest->getAttributes();
          $relacionamentos = $jsonApiRequest->getRelationships();
          $parametros = $this->getParametros($request);
          $include = $this->getInclude($request,Product::class);
          $userRquest = $request->user();
          $dadosLog = [];
          $logRelacionamentos = [];
          // $userDB = $relacionamentos["user"]['data'];
          
          if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'])) {
            throw new Exception("backEnd.erro.user.notPermission");
          }

          $product = new Product();

          $product->name = $attributes['name'];
          $product->status = $attributes['status'];
          $product->image = $attributes['image'];
          
          if(!$product->save()){
            return $this->invalidOperation("backEnd.erro.product.salvar");
          }


          $resultado = Product::findOrFail( (int) $product->id);

          if ($include) {
              $resultado->load($include);
          }

          return $this->getJsonApiResponse($resultado,$this->getInclude($request));
      } catch (Exception $e) {
        return $this->errorHandle($e,mensagemFinal("cadastrarNota"));
      }
    }

    public function editar(Request $request,$id){
      try {
        $jsonApiRequest = new JsonApiRequestService($request);
        $attributes = $jsonApiRequest->getAttributes();
        $relacionamentos = $jsonApiRequest->getRelationships();
        $parametros = $this->getParametros($request);
        $include = $this->getInclude($request,Product::class);
        $userRquest = $request->user();

        $product = Product::find($id);
      
        $product->name = $attributes['name'];
        $product->status = $attributes['status'];
        $product->image = $attributes['image'];

        if(!$product->save()){
          return $this->invalidOperation("backEnd.erro.product.salvar");
        }

        $resultado = Product::findOrFail( (int) $product->id);

        if ($include) {
            $resultado->load($include);
        }

        return $this->getJsonApiResponse($resultado,$this->getInclude($request));
      } catch (Exception $e) {
        return $this->errorHandle($e,mensagemFinal("cadastrarNota"));
      }
    }
    
    public function excluir(Request $request, $id){
      try {
          $parametros = $this->getParametros($request);
          $include = $this->getInclude($request,Product::class);
          $userRequest = $request->user();

          if (!($userRequest->pegaPermissoes()['is_administrador'] || $userRequest->pegaPermissoes()['is_funcionario'])) {
              throw new Exception("backEnd.erro.user.notPermission");
          }

          $product = Product::findOrFail($id);
          
          $events = Event::where('product_id',$product->id)->get();
          if (isset($events)) {
            foreach ($events as $event) {
              $event->product_id = null;
              if(!$event->save()){
                return $this->invalidOperation("backEnd.erro.event.edit");
              }
            }
          }

          $expenses = Expense::where('product_id',$product->id)->get();
          if (isset($expenses)) {
            foreach ($expenses as $expense) {
              $expense->product_id = null;
              if(!$expense->save()){
                return $this->invalidOperation("backEnd.erro.expense.edit");
              }
            }
          }
          
          $planProducts = PlanProduct::where('product_id',$product->id)->get();
          if (isset($planProducts)) {
            foreach ($planProducts as $planProduct) {
              $planProduct->product_id = null;
              if(!$planProduct->save()){
                return $this->invalidOperation("backEnd.erro.planProduct.edit");
              }
            }
          }

          if (!$product->delete()) {
              return $this->invalidOperation("backEnd.erro.product.delete");
          }
          
          return $this->getJsonApiResponse([]);
      } catch (Exception $e) {
        return $this->errorHandle($e,mensagemFinal("excluirAnexo"));
      }
    }
}