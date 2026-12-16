<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;

use App\Account;

class AccountControllerApp extends Controller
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

            $include = $this->getInclude($request,Account::class);
            $parametros = $this->getParametros($request);
            $userRquest = $request->user();


            $query = Account::selectRaw(getCampos(Account::class,true));

            if (isset($parametros['me'])) {
                $query->where('user_id',$userRquest->id);
            }else{
                // $userRquest->permissions
            }

            if ($include) {
            $query->with($include);
            }

            if (isset($parametros['paginacao'])) {
                $meta = $this->criaPaginacao($query, $parametros, Account::class);
            }else{
                $meta = null;
            }

            $resultado = $query->get();

            return $this->getJsonApiResponse($resultado,$this->getInclude($request),$meta);

        } catch (Exception $e) {
            return $this->errorHandle($e, mensagemFinal("listarPlan"));
        }

    }

    public function cadastrar(Request $request){
        try {
            $jsonApiRequest = new JsonApiRequestService($request);
            $attributes = $jsonApiRequest->getAttributes();
            $relacionamentos = $jsonApiRequest->getRelationships();
            $parametros = $this->getParametros($request);
            $include = $this->getInclude($request,Account::class);
            $userRquest = $request->user();
            $dadosLog = [];
            $logRelacionamentos = [];
            // $userDB = $relacionamentos["user"]['data'];

            $account = new Account();
            $account->status = 'ativo';
            $account->type = $attributes['type'];
            $account->agency = $attributes['agency'];
            $account->code_agency = $attributes['code_agency'];
            $account->account = $attributes['account'];
            $account->account_code = $attributes['account_code'];
            $account->wallet = $attributes['wallet'];
            $account->pix = $attributes['pix'];
            
            $account->bank_id = $relacionamentos["bank"]['data']["id"];
            $account->user_id = $userRquest->id;

            if(!$account->save()){
                return $this->invalidOperation("backEnd.erro.account.salvar");
            }

            $resultado = Account::findOrFail( (int) $account->id);

            if ($include) {
                $resultado->load($include);
            }

            return $this->getJsonApiResponse($resultado,$this->getInclude($request));
        } catch (Exception $e) {
          return $this->errorHandle($e,mensagemFinal("cadastrarNota"));
        }
      }
      
      public function visualizar(Request $request, $id){
        try {
          $includeSimple = $this->getInclude($request);
          $include = $this->getInclude($request,Account::class);
          $parametros = $this->getParametros($request);
  
          $user = $request->user();
          $account = Account::findOrFail( (int) $id);
          
          if ($include) {
            $account->load($include);
          }

          return $this->getJsonApiResponse($account,$this->getInclude($request));
        } catch (Exception $e) {
          return $this->errorHandle($e, mensagemFinal("proprioUsuario"));
        }
      }
   
}