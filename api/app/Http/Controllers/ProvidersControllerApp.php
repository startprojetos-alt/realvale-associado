<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;

use App\Provider;
use App\Account;
use App\Address;
use App\AdditionalBudget;
use App\Claim;

class ProvidersControllerApp extends Controller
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
        $include = $this->getInclude($request,Provider::class);
        $parametros = $this->getParametros($request);

        $user = $request->user();
        $provider = Provider::findOrFail( (int) $id);
        
        if ($include) {
          $provider->load($include);
        }
        
        return $this->getJsonApiResponse($provider,$this->getInclude($request));
      } catch (Exception $e) {
        return $this->errorHandle($e, mensagemFinal("proprioUsuario"));
      }
    }
          
    public function listar(Request $request){
      try {

        // -*- visualizar os dados iniciais para a logica
        $include = $this->getInclude($request,Provider::class); // busca o parametro include da requisição
        $parametros = $this->getParametros($request); // busca todos os outros parametros da requisição
        // $user = $request->user(); // busca os dados do usuario logado
        // -*- variaveis de controle
        // $unica = false;
        // -*- inicia a consulta
        $query = Provider::selectRaw(getCampos(Provider::class,true));

        $resultado = $query->get();

        if (isset($parametros['paginacao'])) {
          $meta = $this->criaPaginacao($query, $parametros, Provider::class);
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
          $include = $this->getInclude($request,Provider::class);
          $userRquest = $request->user();
          $dadosLog = [];
          $logRelacionamentos = [];
          // $userDB = $relacionamentos["user"]['data'];
          
          if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'])) {
            throw new Exception("backEnd.erro.user.notPermission");
          }


          $address = new Address();
          $addressDB = $relacionamentos["address"]["data"];
          $address->cep = $addressDB['attributes']['cep'];
          $address->address = $addressDB['attributes']['address'];
          $address->number = $addressDB['attributes']['number'];
          $address->district = $addressDB['attributes']['district'];
          $address->complement = $addressDB['attributes']['complement'];
          $address->state_id = $addressDB['relationships']["state"]["data"]["id"];
          $address->city_id = $addressDB['relationships']["city"]["data"]["id"];

          if(!$address->save()){
            return $this->invalidOperation("backEnd.erro.address.salvar");
          }

          $account = new Account();
          $accountDB = $relacionamentos["account"]["data"];
          $account->status = $accountDB['attributes']['status'];
          $account->agency = $accountDB['attributes']['agency'];
          $account->type = $accountDB['attributes']['type'];
          $account->code_agency = $accountDB['attributes']['code_agency'];
          $account->account = $accountDB['attributes']['account'];
          $account->account_code = $accountDB['attributes']['account_code'];
          $account->wallet = $accountDB['attributes']['wallet'];
          $account->sequential_shipment = $accountDB['attributes']['sequential_shipment'];
          $account->card_ticket = $accountDB['attributes']['card_ticket'];
          $account->opening_balance = $accountDB['attributes']['opening_balance'];
          $account->balance = $accountDB['attributes']['balance'];
          $account->maximum_add = $accountDB['attributes']['maximum_add'];
          $account->pix = $accountDB['attributes']['pix'];
          $account->bank_id = $accountDB['relationships']["bank"]["data"]["id"];

          if(!$account->save()){
            return $this->invalidOperation("backEnd.erro.account.salvar");
          }

          $provider = new Provider();

          $provider->fantasy_name = $attributes['fantasy_name'];
          $provider->social_reason = $attributes['social_reason'];
          $provider->status = $attributes['status'];
          $provider->document = $attributes['document'];
          $provider->segment = $attributes['segment'];
          $provider->goal = $attributes['goal'];
          $provider->municipal_registration = $attributes['municipal_registration'];
          $provider->state_registration = $attributes['state_registration'];
          $provider->telephone = $attributes['telephone'];
          $provider->email = $attributes['email'];
          $provider->address_id = $address->id;
          $provider->account_id = $account->id;

          if(!$provider->save()){
            return $this->invalidOperation("backEnd.erro.provider.salvar");
          }

          $resultado = Provider::findOrFail( (int) $provider->id);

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
        $include = $this->getInclude($request,Provider::class);
        $userRquest = $request->user();
        $dadosLog = [];
        $logRelacionamentos = [];
        // $userDB = $relacionamentos["user"]['data'];
        
        if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'])) {
          throw new Exception("backEnd.erro.user.notPermission");
        }

        $provider = Provider::find($id);

        $address = Address::find($provider->address_id);
        $addressDB = $relacionamentos["address"]["data"];
        $address->cep = $addressDB['attributes']['cep'];
        $address->address = $addressDB['attributes']['address'];
        $address->number = $addressDB['attributes']['number'];
        $address->district = $addressDB['attributes']['district'];
        $address->complement = $addressDB['attributes']['complement'];
        $address->state_id = $addressDB['relationships']["state"]["data"]["id"];
        $address->city_id = $addressDB['relationships']["city"]["data"]["id"];

        if(!$address->save()){
          return $this->invalidOperation("backEnd.erro.address.salvar");
        }

        $account = Account::find($provider->account_id);
        $accountDB = $relacionamentos["account"]["data"];
        $account->status = $accountDB['attributes']['status'];
        $account->agency = $accountDB['attributes']['agency'];
        $account->type = $accountDB['attributes']['type'];
        $account->code_agency = $accountDB['attributes']['code_agency'];
        $account->account = $accountDB['attributes']['account'];
        $account->account_code = $accountDB['attributes']['account_code'];
        $account->wallet = $accountDB['attributes']['wallet'];
        $account->sequential_shipment = $accountDB['attributes']['sequential_shipment'];
        $account->card_ticket = $accountDB['attributes']['card_ticket'];
        $account->opening_balance = $accountDB['attributes']['opening_balance'];
        $account->balance = $accountDB['attributes']['balance'];
        $account->maximum_add = $accountDB['attributes']['maximum_add'];
        $account->pix = $accountDB['attributes']['pix'];
        $account->bank_id = $accountDB['relationships']["bank"]["data"]["id"];

        if(!$account->save()){
          return $this->invalidOperation("backEnd.erro.account.salvar");
        }

        $provider->fantasy_name = $attributes['fantasy_name'];
        $provider->social_reason = $attributes['social_reason'];
        $provider->status = $attributes['status'];
        $provider->document = $attributes['document'];
        $provider->segment = $attributes['segment'];
        $provider->goal = $attributes['goal'];
        $provider->municipal_registration = $attributes['municipal_registration'];
        $provider->state_registration = $attributes['state_registration'];
        $provider->telephone = $attributes['telephone'];
        $provider->email = $attributes['email'];

        if(!$provider->save()){
          return $this->invalidOperation("backEnd.erro.provider.salvar");
        }

        $resultado = Provider::findOrFail( (int) $provider->id);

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
          $include = $this->getInclude($request,Provider::class);
          $userRequest = $request->user();

          if (!($userRequest->pegaPermissoes()['is_administrador'] || $userRequest->pegaPermissoes()['is_funcionario'])) {
              throw new Exception("backEnd.erro.user.notPermission");
          }

          $provider = Provider::findOrFail($id);
          $address = Address::find($provider->address_id);
          $account = Account::find($provider->account_id);
          
          $additionalBudgets = AdditionalBudget::where('provider_id',$provider->id)->get();
          if (isset($additionalBudgets)) {
            foreach ($additionalBudgets as $additionalBudget) {
              $additionalBudget->provider_id = null;
              if(!$additionalBudget->save()){
                return $this->invalidOperation("backEnd.erro.additionalBudget.edit");
              }
            }
          }

          $clains = Claim::where('provider_id',$provider->id)->get();
          if (isset($clains)) {
            foreach ($clains as $claim) {
              $claim->provider_id = null;
              if(!$claim->save()){
                return $this->invalidOperation("backEnd.erro.claim.edit");
              }
            }
          }

          if (!$provider->delete()) {
              return $this->invalidOperation("backEnd.erro.provider.delete");
          }
          if (!$address->delete()) {
              return $this->invalidOperation("backEnd.erro.address.delete");
          }
          if (!$account->delete()) {
              return $this->invalidOperation("backEnd.erro.account.delete");
          }
          
          return $this->getJsonApiResponse([]);
      } catch (Exception $e) {
        return $this->errorHandle($e,mensagemFinal("excluirAnexo"));
      }
    }
}