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
use App\User;
use App\Address;
use App\SendEmail;
use App\Permission;
use App\Vehicle;
use App\Account;
use App\Shipment;
use App\RequestCollection;
use App\Solicitation;
use App\Claim;
use App\Expense;
use App\Ticket;
use App\AdditionalBudget;
use App\Price;
use App\UserSurvey;
use App\History;
use App\Balance;
use DB;

class UsersControllerApp extends Controller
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
  public function authenticate(Request $request){
    try {
      // valida presença de dados
      $email = $request->get('email');
      if (empty($email)) {
        return $this->invalidOperation("backEnd.erro.user.emailPresence",422);
      }
      $password = $request->get('password');
      if (empty($password)) {
        return $this->invalidOperation("backEnd.erro.user.passwordPresence",422);
      }
      $user = User::where("email",$email)->first();
      // presença de email
      if (empty($user)) {
        return $this->invalidOperation("backEnd.erro.user.invalidEmail",422);
      }

      // valida senha
      if (md5($password) !== $user->password) {
        return $this->invalidOperation("backEnd.erro.user.invalidPassword",422);
      }

      //valida se o status dele esta em aguardo
      if ($user->status != "ativo") {
       return $this->invalidOperation("backEnd.erro.user.notAut",422);
      }
      
      $user->load(['permissions']);
      $valido = false;

      foreach ($user->permissions as $value) {
        if($value->type != 'associado'){
          $valido = true; 
        }
      }

      if (!$valido) {
        return $this->invalidOperation("backEnd.erro.user.notPermission",422);
      }

      $segredo = $this->buscarChaveAcesso();
      $token = $user->createToken($segredo)->accessToken;

      $user->atualizarCacheSessao();
      // $dadosLog = [];
      // $dadosLog['model'] = $user;
      // $dadosLog['tipo'] = 'login';

      // LogService::salvar(LogService::ESPECIAL,$user,$dadosLog);

      // retorna token
      return response()->json(['token' => $token],200);
    } catch (Exception $e) {
      return $this->errorHandle($e, mensagemFinal("authenticateUsuario"));
    }
  }

  public function changePassword(Request $request){
    try {
      // valida presença de dados
      $senhaAtual = $request->get('senha_atual');
      $novaSenha = $request->get('nova_senha');
      $confirmarSenha = $request->get('confirmar_senha');
      $user = $request->user();

      // valida senha
      if(!$senhaAtual){
        return $this->invalidOperation("backEnd.erro.senhaAtual.presence",422);
      }
      
      if(!$novaSenha){
        return $this->invalidOperation("backEnd.erro.novaSenha.presence",422);
      }
      
      if(!$confirmarSenha){
        return $this->invalidOperation("backEnd.erro.confirmarSenha",422);
      }

      if (md5($senhaAtual) != $user->password) {
        return $this->invalidOperation("backEnd.erro.user.invalidPassword",422);
      }

      if($novaSenha != $confirmarSenha){
        return $this->invalidOperation("backEnd.erro.user.invalidNewPassword",422);
      }

      $userFind = User::find($user->id);
      
      $userFind->password = md5($novaSenha); 

      if(!$userFind->save()){
        return $this->invalidOperation("backEnd.erro.user.save",422);
      }

      return response()->json(true,200);
    } catch (Exception $e) {
      return $this->errorHandle($e, mensagemFinal("authenticateUsuario"));
    }
  }

  public function changeUserPassword(Request $request){
    try {
      // valida presença de dados
      $novaSenha = $request->get('nova_senha');
      $confirmarSenha = $request->get('confirmar_senha');
      $user_id = $request->get('user_id');
      $user = $request->user();

      // valida senha
      
      if(!$novaSenha){
        return $this->invalidOperation("backEnd.erro.novaSenha.presence",422);
      }
      
      if(!$confirmarSenha){
        return $this->invalidOperation("backEnd.erro.confirmarSenha",422);
      }

      if($novaSenha != $confirmarSenha){
        return $this->invalidOperation("backEnd.erro.user.invalidNewPassword",422);
      }

      if(!($user->pegaPermissoes()['is_administrador'] || $user->pegaPermissoes()['is_associado'])){
        return $this->invalidOperation("backEnd.erro.user.notPermission",422);
      }

      $userFind = User::find($user_id);
      
      $userFind->password = md5($novaSenha); 

      if(!$userFind->save()){
        return $this->invalidOperation("backEnd.erro.user.save",422);
      }

      return response()->json(true,200);
    } catch (Exception $e) {
      return $this->errorHandle($e, mensagemFinal("authenticateUsuario"));
    }
  }

  private function buscarChaveAcesso($opcao = null){
    if ($opcao) {
      // switch ($opcao) {
      //   case 1:
      //     break;
      // }
    }else{

      $primeiraChave = DB::table("oauth_clients")->where('revoked',0)->first();

      if ($primeiraChave) {
        return $primeiraChave->secret;
      }else{
        return $this->invalidOperation("backEnd.erro.usuario.chaves");
      }
    }
  }
  
  public function listar(Request $request){
    try {
        $include = $this->getInclude($request,User::class);
        $parametros = $this->getParametros($request);

        $user = $request->user();
        $meta = null;
        $query = User::selectRaw(getCampos(User::class,true));

        if ($parametros) {
          if (isset($parametros['me'])) {
            $query->where("id",$user->id);
          }
          if (isset($parametros['responsavel'])) {
            $permissionsIds = Permission::where('type',"!=",'associado')->get('id')->pluck('id')->all();
            $usersIds = DB::table('users_permissions')->whereIn('permission_id',$permissionsIds)->get('user_id')->pluck('user_id')->all();
            $query->whereIn('id',$usersIds);
          }
          if (isset($parametros['type'])) {
            $permissionsIds = Permission::where('type',$parametros['type'])->get('id')->pluck('id')->all();
            $usersIds = DB::table('users_permissions')->whereIn('permission_id',$permissionsIds)->get('user_id')->pluck('user_id')->all();
            $query->whereIn('id',$usersIds);
          }
        }
        
        if (isset($parametros['me'])) {
          $retorno = $query->first();
          if ($retorno) {
            $retorno->load(['permissions']);
            $valido = false;
            foreach ($retorno->permissions as $permission) {
              if ($permission->type != 'associado') {
                $valido = true;
              }
            }
            if (!$valido) {
              throw new Exception("backEnd.erro.user.notPermission");
            }
          }
        }else{
          if (isset($parametros['paginacao'])) {
              $meta = $this->criaPaginacao($query, $parametros, User::class);
          }
          $retorno = $query->get();
        }


        if ($include) {
          $retorno->load($include);
        }
        return $this->getJsonApiResponse($retorno,$this->getInclude($request),$meta);
    } catch (Exception $e) {
      return $this->errorHandle($e, mensagemFinal("proprioUsuario"));
    }
  }

  public function changePage(Request $request){
    $usuario = $request->user();
    $post = $request->json();
    $parametros = $this->getParametros($request);

    $user = User::findOrFail($usuario->id);
    $user->per_page = $post->get('per_page');
    if (!$user->save()) {
      throw new Exception("backEnd.erro.user.save");
    }

    $resultado = User::findOrFail($user->id);

    return $this->getJsonApiResponse($resultado,$this->getInclude($request));

  }

  public function relatorioAssociado(Request $request){
    $usuario = $request->user();
    $post = $request->json();
    $parametros = $this->getParametros($request);
    $includes = ['address','address.city','address.state','regional','vehicles','vehicles.plan','vehicles.planProducts'];
    if (!($usuario->pegaPermissoes()['is_administrador'] || $usuario->pegaPermissoes()['is_funcionario'])) {
      throw new Exception("backEnd.erro.user.notPermission");
    }
    $name = $post->get('name'); 
    $documento = $post->get('documento'); 
    $data_nascimento_inicial = $post->get('data_nascimento_inicial'); 
    $data_nascimento_final = $post->get('data_nascimento_final'); 
    $state = $post->get('state'); 
    $city = $post->get('city'); 
    $address = $post->get('address'); 
    $district = $post->get('district'); 
    $number = $post->get('number'); 
    $telephone = $post->get('telephone'); 
    $email = $post->get('email'); 

    $regionais_selecionadas = $post->get('regionais_selecionadas');
    $status_selecionados = $post->get('status_selecionados');

    $asssociados = User::whereRelation('permissions', 'type', 'associado');

    if($name){
      $asssociados->where('name', 'LIKE', '%'. $name .'%');
    }

    if($documento){
      $asssociados->where('document', 'LIKE', '%'. $documento .'%');
    }

    if($data_nascimento_inicial){
      $asssociados->whereDate('birth_date','>=', $data_nascimento_inicial);
    }

    if($data_nascimento_final){
      $asssociados->whereDate('birth_date','<=', $exibe_data_nascimento);
    }
    if($state){
      $asssociados->whereRelation('address.state', 'name', 'LIKE', '%'. $state['name'] .'%');
    }
    
    if($city){
      $asssociados->whereRelation('address.city', 'name', 'LIKE', '%'. $city['name'] .'%');
    }

    if($address){
      $asssociados->whereRelation('address', 'address', 'LIKE', '%'. $exibe_endereco .'%');
    }

    if($district){
      $asssociados->whereRelation('address', 'district', 'LIKE', '%'. $exibe_bairro .'%');
    }

    if($number){
      $asssociados->whereRelation('address', 'number', 'LIKE', '%'. $exibe_numero .'%');
    }

    if($telephone){
      $asssociados->where('telephone', 'LIKE', '%'. $exibe_telefone .'%');
    }

    if($email){
      $asssociados->where('email', 'LIKE', '%'. $exibe_email .'%');
    }

    if($regionais_selecionadas){
      $asssociados->whereIn('regional_id', $regionais_selecionadas);
    }

    if($status_selecionados){
      $asssociados->whereIn('status', $status_selecionados);
    }

    $resultado = $asssociados->get();
    
    $resultado->load($includes);
    
    return $this->getJsonApiResponse($resultado,$includes);

  }
  
  public function visualizar(Request $request, $id){
    try {

      $parametros = $this->getParametros($request);
      $include = $this->getInclude($request);
      $userBase = $request->user();

      $user = User::findOrFail( (int) $id);
      
      if($userBase->id != $user->id){
        $valido = false;
        foreach ($userBase->permissions as $permission) {
            if($permission->type == 'administrador' || $permission->type == 'funcionario'){
                $valido = true;
            }
        }

        if (!$valido) {
            throw new Exception("backEnd.erro.solicitation.notPermission",404);
        }   
      }

      if ($include) {
        $user->load($include);
      }

      return $this->getJsonApiResponse($user,$this->getInclude($request));

    } catch (Exception $e) {
      return $this->errorHandle($e,mensagemFinal("visualizarAssembleia"));
    }
  }
      
  public function editar(Request $request,$id){
    try {
    
        $jsonApiRequest = new JsonApiRequestService($request);
        $attributes = $jsonApiRequest->getAttributes();
        $relacionamentos = $jsonApiRequest->getRelationships();
        $parametros = $this->getParametros($request);
        $include = $this->getInclude($request,User::class);
        $userRquest = $request->user();
        $dadosLog = [];
        $logRelacionamentos = [];

        $user = User::find($id);

        if($user->id == $userRquest->id){
          $addressDB = $relacionamentos["address"]["data"];
          $user->name = $attributes['name'];
          $user->document = $attributes['document'];
          $user->telephone = $attributes['telephone'];
          $user->email = $attributes['email'];
          $user->birth_date = $attributes['birth_date'];
          if ($attributes['image']) {
            $user->image = $attributes['image'];
          }
          $address = Address::find($user->address_id);
          $address->cep = $addressDB['attributes']['cep']; 
          $address->address = $addressDB['attributes']['address']; 
          $address->number = $addressDB['attributes']['number']; 
          $address->complement = $addressDB['attributes']['complement']; 
          $address->district = $addressDB['attributes']['district']; 
          $address->city_id = $addressDB["relationships"]["city"]["data"]["id"];
          $address->state_id = $addressDB["relationships"]["state"]["data"]["id"];
          
          if(!$address->save()){
            return $this->invalidOperation("backEnd.erro.address.salvar");
          }
        }else{
          $administrador = false;
          $vehicles = false;
          $funcionario = false;
          $consultor = false;
          $gerente = false;
          $address = Address::find($user->address_id);
          $permisions = [];
          $permisionsRemove = [];
          $permissionsDB = $relacionamentos["permissions"]["data"];

          $user->name = $attributes['name'];
          $user->document = $attributes['document'];
          $user->birth_date = date('Y-m-d',strtotime($attributes['birth_date']));
          $user->accession = date('Y-m-d');
          $user->telephone = $attributes['telephone'];
          $user->email = $attributes['email'];
          $user->status = $attributes['status'];
    
          $address->cep = $relacionamentos["address"]["data"]["attributes"]["cep"];
          $address->address = $relacionamentos["address"]["data"]["attributes"]["address"];
          $address->number = $relacionamentos["address"]["data"]["attributes"]["number"];
          $address->district = $relacionamentos["address"]["data"]["attributes"]["district"];
          $address->complement = $relacionamentos["address"]["data"]["attributes"]["complement"];
          $address->state_id = $relacionamentos["address"]["data"]["relationships"]["state"]["data"]["id"];
          $address->city_id = $relacionamentos["address"]["data"]["relationships"]["city"]["data"]["id"];

          foreach ($permissionsDB as $permission) {
            if($permission['id'] == 1){
              if (!$userRquest->pegaPermissoes()['is_administrador']) {
                throw new Exception("backEnd.erro.user.notPermission");
              }
              $administrador = true;
            }
            
            if($permission['id'] == 2){
              if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'] || $userRquest->pegaPermissoes()['is_gerente'] || $userRquest->pegaPermissoes()['is_consultor'])) {
                throw new Exception("backEnd.erro.user.notPermission");
              }
              $vehicles = true;
            }
            
            if($permission['id'] == 3){
              if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'] || $userRquest->pegaPermissoes()['is_gerente'])) {
                throw new Exception("backEnd.erro.user.notPermission");
              }
    
              $user->regional_id = $relacionamentos["regional"]["data"]["id"];
              $user->cooperative_id = $relacionamentos["cooperative"]["data"]["id"];
              $user->manager_id = $relacionamentos["manager"]["data"]["id"];
    
              $user->value_payment_accession = $attributes["value_payment_accession"];
              $user->format_payment_residual = $attributes["format_payment_residual"];
              $user->value_payment_residual = $attributes["value_payment_residual"];
              $user->value_payment_accession_manager = $attributes["value_payment_accession_manager"];
              $user->format_payment_residual_manager = $attributes["format_payment_residual_manager"];
              $user->value_payment_residual_manager = $attributes["value_payment_residual_manager"];
              
              $consultor = true;
            }
    
            if($permission['id'] == 4){
              if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'])) {
                throw new Exception("backEnd.erro.user.notPermission");
              }
              $funcionario = true;
            }
            
            if($permission['id'] == 5){
              if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'])) {
                throw new Exception("backEnd.erro.user.notPermission");
              }
              $gerente = true;
              
              $user->regional_id = $relacionamentos["regional"]["data"]["id"];
              $user->cooperative_id = $relacionamentos["cooperative"]["data"]["id"];
    
              $user->value_payment_accession = $attributes["value_payment_accession"];
              $user->format_payment_residual = $attributes["format_payment_residual"];
              $user->value_payment_residual = $attributes["value_payment_residual"];
            }
            array_push($permisions,$permission['id']);
          }

          $user->load(['permissions']);

          foreach ($user->permissions as $permission) {
            if($permission->id == 1){
              if (!$administrador) {
                array_push($permisionsRemove,$permission->id);
              }
            }

            if($permission->id == 2){
              if (!$vehicles) {
                array_push($permisionsRemove,$permission->id);
              }
            }

            if($permission->id == 3){
              if(!$consultor){
                array_push($permisionsRemove,$permission->id);
              }
            }

            if($permission->id == 4){
              if (!$funcionario) {
                array_push($permisionsRemove,$permission->id);
              }
            }

            if($permission->id == 5){
              if ($gerente) {
                array_push($permisionsRemove,$permission->id);
              }
            }

          }

          if(!$address->save()){
            return $this->invalidOperation("backEnd.erro.user.addressSalvar");
          }
      
          if(!$user->save()){
            return $this->invalidOperation("backEnd.erro.user.salvar");
          }
      
          if($vehicles){
            $user->load(['vehicles']);

            $vehicles  = $user->vehicles->pluck('id')->toArray();
            
            $vehiclesNovos    = array_column($relacionamentos["vehicles"]["data"], 'id');

            $vehiclesExcluidos = array_diff($vehicles, $vehiclesNovos);

            $vehiclesExcluidosQuery = Vehicle::whereIn('id',$vehiclesExcluidos);
            $vehiclesExcluidos = $vehiclesExcluidosQuery->get();

            foreach ($vehiclesExcluidos as $vehicleExcluido) {
              $vehicleExcluido->planProducts()->detach();
              $vehicleExcluido->delete();
            }

            foreach ($relacionamentos["vehicles"]["data"] as $vehicle) {
              $veiculo = new Vehicle();

              if($vehicle["id"]){
                $veiculo = Vehicle::find($vehicle["id"]);
              }

              $veiculo->status = $vehicle["attributes"]["status"];
              $veiculo->plate = $vehicle["attributes"]["plate"];
              $veiculo->chassi = $vehicle["attributes"]["chassi"];
              $veiculo->year = $vehicle["attributes"]["year"];
              $veiculo->mode_use = $vehicle["attributes"]["mode_use"];
              $veiculo->due_date = $vehicle["attributes"]["due_date"];
              $veiculo->value_fipe = $vehicle["attributes"]["value_fipe"];
              $veiculo->design_id = $vehicle["relationships"]["design"]["data"]["id"];
              $veiculo->automaker_id = $vehicle["relationships"]["automaker"]["data"]["id"];
              $veiculo->regional_id = $vehicle["relationships"]["regional"]["data"]["id"];
              $veiculo->user_id = $user->id;
              $veiculo->plan_id = $vehicle["relationships"]["plan"]["data"]["id"];
              
              if(!$veiculo->save()){
                return $this->invalidOperation("backEnd.erro.user.vehicleSalvar");
              }

              $veiculo->planProducts()->detach();

              if (isset($vehicle['relationships']['planProducts']['data'])) {
                $planProductRelationships = $vehicle['relationships']['planProducts']['data'];

                $plansProductsIds = collect($planProductRelationships)->pluck("id")->toArray();
        
                $veiculo->planProducts()->attach($plansProductsIds);
              }
            }
          }

          if($funcionario){
            $user->cooperatives()->detach();
            
            if (isset($relacionamentos['cooperatives']['data'])) {
              
              $cooperativesRelationships = $relacionamentos['cooperatives']['data'];

              $cooperativesIds = collect($cooperativesRelationships)->pluck("id")->toArray();
      
              $user->cooperatives()->attach($cooperativesIds);
            }
            
            $user->regionals()->detach();
            if (isset($relacionamentos['regionals']['data'])) {
              $regionalsRelationships = $relacionamentos['regionals']['data'];

              $regionalsIds = collect($regionalsRelationships)->pluck("id")->toArray();
      
              $user->regionals()->attach($regionalsIds);
            }
          }

          if ($consultor || $gerente) {
            $accounts = Account::where("user_id",$user->id)->get();
            
            if (isset($accounts)) {
              
              $accountRequestCollection = collect($relacionamentos['accounts']['data'])->pluck("id")->toArray();
              $accountCollection = collect($accounts)->pluck("id")->toArray();
              $diffAccont = collect($accountCollection)->diff($accountRequestCollection);
              if(count($diffAccont)){
                $accountsDelete = Account::where("id",$diffAccont)->get();
  
                foreach ($accountsDelete as $account) {
                  $account->delete();
                }
              }
  
              foreach ($relacionamentos['accounts']['data'] as $accountDB) {
                $account = new Account();
                if($accountDB['id']){
                  $account = Account::find($accountDB['id']);
                }
                
                $account->status = 'ativo';
                $account->type = $accountDB["attributes"]["type"];
                $account->agency = $accountDB["attributes"]["agency"];
                $account->code_agency = $accountDB["attributes"]["code_agency"];
                $account->account = $accountDB["attributes"]["account"];
                $account->account_code = $accountDB["attributes"]["account_code"];
                $account->wallet = $accountDB["attributes"]["wallet"];
                $account->pix = $accountDB["attributes"]["pix"];
                $account->user_id = $user->id;
                $account->bank_id = $accountDB["relationships"]["bank"]["data"]["id"];
  
                if(!$account->save()){
                  return $this->invalidOperation("backEnd.erro.user.accountSalvar");
                }
              }
            }
          }

          $user->permissions()->attach($permisions);
        }

        if(!$user->save()){
          return $this->invalidOperation("backEnd.erro.user.salvar");
        }

        $resultado = User::findOrFail( (int) $user->id);

        if ($include) {
            $resultado->load($include);
        }

        return $this->getJsonApiResponse($resultado,$this->getInclude($request));
    } catch (Exception $e) {
      return $this->errorHandle($e,mensagemFinal("cadastrarNota"));
    }
  }

  public function cadastrar(Request $request){
    try {
    
      $jsonApiRequest = new JsonApiRequestService($request);
      $attributes = $jsonApiRequest->getAttributes();
      $relacionamentos = $jsonApiRequest->getRelationships();
      $parametros = $this->getParametros($request);
      $include = $this->getInclude($request,User::class);
      $userRquest = $request->user();
      
      $vehicles = false;
      $funcionario = false;
      $consultor = false;
      $gerente = false;
      $user = new User;
      $address = new Address;
      $permisions = [];
      $permissionsDB = $relacionamentos["permissions"]["data"];
      
      $user->name = $attributes['name'];
      $user->document = $attributes['document'];
      $user->birth_date = date('Y-m-d',strtotime($attributes['birth_date']));
      $user->accession = date('Y-m-d');
      $user->telephone = $attributes['telephone'];
      $user->email = $attributes['email'];
      $user->status = $attributes['status'];
      $user->password = $attributes['password'];


      $address->cep = $relacionamentos["address"]["data"]["attributes"]["cep"];
      $address->address = $relacionamentos["address"]["data"]["attributes"]["address"];
      $address->number = $relacionamentos["address"]["data"]["attributes"]["number"];
      $address->district = $relacionamentos["address"]["data"]["attributes"]["district"];
      $address->complement = $relacionamentos["address"]["data"]["attributes"]["complement"];
      $address->state_id = $relacionamentos["address"]["data"]["relationships"]["state"]["data"]["id"];
      $address->city_id = $relacionamentos["address"]["data"]["relationships"]["city"]["data"]["id"];

      foreach ($permissionsDB as $permission) {
        if($permission['id'] == 1){
          if (!$userRquest->pegaPermissoes()['is_administrador']) {
            throw new Exception("backEnd.erro.user.notPermission");
          }
        }
        
        if($permission['id'] == 2){
          if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'] || $userRquest->pegaPermissoes()['is_gerente'] || $userRquest->pegaPermissoes()['is_consultor'])) {
            throw new Exception("backEnd.erro.user.notPermission");
          }
          $vehicles = true;
        }
        
        if($permission['id'] == 3){
          if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'] || $userRquest->pegaPermissoes()['is_gerente'])) {
            throw new Exception("backEnd.erro.user.notPermission");
          }

          $user->regional_id = $relacionamentos["regional"]["data"]["id"];
          $user->cooperative_id = $relacionamentos["cooperative"]["data"]["id"];
          $user->manager_id = $relacionamentos["manager"]["data"]["id"];

          $user->value_payment_accession = $attributes["value_payment_accession"];
          $user->format_payment_residual = $attributes["format_payment_residual"];
          $user->value_payment_residual = $attributes["value_payment_residual"];
          $user->value_payment_accession_manager = $attributes["value_payment_accession_manager"];
          $user->format_payment_residual_manager = $attributes["format_payment_residual_manager"];
          $user->value_payment_residual_manager = $attributes["value_payment_residual_manager"];
          
          $consultor = true;
        }

        if($permission['id'] == 4){
          if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'])) {
            throw new Exception("backEnd.erro.user.notPermission");
          }
          $funcionario = true;
        }
        
        if($permission['id'] == 5){
          if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'])) {
            throw new Exception("backEnd.erro.user.notPermission");
          }
          $gerente = true;
          
          $user->regional_id = $relacionamentos["regional"]["data"]["id"];
          $user->cooperative_id = $relacionamentos["cooperative"]["data"]["id"];

          $user->value_payment_accession = $attributes["value_payment_accession"];
          $user->format_payment_residual = $attributes["format_payment_residual"];
          $user->value_payment_residual = $attributes["value_payment_residual"];
        }
        array_push($permisions,$permission['id']);
      }

      if(!$address->save()){
        return $this->invalidOperation("backEnd.erro.user.addressSalvar");
      }
      
      $user->address_id = $address->id;
      if(!$user->save()){
        return $this->invalidOperation("backEnd.erro.user.salvar");
      }
      
      if($vehicles){
        $relacionamentos["address"]["data"]["relationships"]["state"]["data"]["id"];
        foreach ($relacionamentos["vehicles"]["data"] as $vehicle) {
          $veiculo = new Vehicle();

          $veiculo->status = $vehicle["attributes"]["status"];
          $veiculo->plate = $vehicle["attributes"]["plate"];
          $veiculo->chassi = $vehicle["attributes"]["chassi"];
          $veiculo->year = $vehicle["attributes"]["year"];
          $veiculo->mode_use = $vehicle["attributes"]["mode_use"];
          $veiculo->due_date = $vehicle["attributes"]["due_date"];
          $veiculo->value_fipe = $vehicle["attributes"]["value_fipe"];
          $veiculo->design_id = $vehicle["relationships"]["design"]["data"]["id"];
          $veiculo->automaker_id = $vehicle["relationships"]["automaker"]["data"]["id"];
          $veiculo->regional_id = $vehicle["relationships"]["regional"]["data"]["id"];
          $veiculo->user_id = $user->id;
          $veiculo->plan_id = $vehicle["relationships"]["plan"]["data"]["id"];
          
          if(!$veiculo->save()){
            return $this->invalidOperation("backEnd.erro.user.vehicleSalvar");
          }

          if (isset($vehicle['relationships']['planProducts']['data'])) {
            $planProductRelationships = $vehicle['relationships']['planProducts']['data'];

            $plansProductsIds = collect($planProductRelationships)->pluck("id")->toArray();
    
            $veiculo->planProducts()->attach($plansProductsIds);
          }
        }
      }

      if($funcionario){
        if (isset($relacionamentos['cooperatives']['data'])) {
          $cooperativesRelationships = $relacionamentos['cooperatives']['data'];

          $cooperativesIds = collect($cooperativesRelationships)->pluck("id")->toArray();
  
          $user->cooperatives()->attach($cooperativesIds);
        }

        if (isset($relacionamentos['regionals']['data'])) {
          $regionalsRelationships = $relacionamentos['regionals']['data'];

          $regionalsIds = collect($regionalsRelationships)->pluck("id")->toArray();
  
          $user->regionals()->attach($regionalsIds);
        }
      }

      if ($consultor || $gerente) {
        foreach ($relacionamentos['accounts']['data'] as $accountDB) {
          $account = new Account();
          
          $account->status = 'ativo';
          $account->type = $accountDB["attributes"]["type"];
          $account->agency = $accountDB["attributes"]["agency"];
          $account->code_agency = $accountDB["attributes"]["code_agency"];
          $account->account = $accountDB["attributes"]["account"];
          $account->account_code = $accountDB["attributes"]["account_code"];
          $account->wallet = $accountDB["attributes"]["wallet"];
          $account->pix = $accountDB["attributes"]["pix"];
          $account->user_id = $user->id;
          $account->bank_id = $accountDB["relationships"]["bank"]["data"]["id"];

          if(!$account->save()){
            return $this->invalidOperation("backEnd.erro.user.accountSalvar");
          }
        }
      }


      $user->permissions()->attach($permisions);

      $resultado = User::findOrFail( (int) $user->id);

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
      $include = $this->getInclude($request,User::class);
      $userRequest = $request->user();

      $user = User::findOrFail($id);

      if (!($userRequest->pegaPermissoes()['is_administrador'] || $userRequest->pegaPermissoes()['is_funcionario'])) {
        throw new Exception("backEnd.erro.user.notPermission");
      }
      
      // foreach ($user->permissions as $permission) {
        
        // if($permission['id'] == 2){
        //   foreach ($user->vehicles as $vehicle) {
        //     if (count($vehicle->planProducts())) {
        //       $vehicle->planProducts()->detach();
        //     }

        //     if(!$vehicle->delete()){
        //       return $this->invalidOperation("backEnd.erro.user.veiculoDelete");
        //     }
        //   }
        // }

        // if($permission['id'] == 3 || $permission['id'] == 5){

        //   foreach ($user->accounts as $account) {
        //     if(!$account->delete()){
        //       return $this->invalidOperation("backEnd.erro.user.accountDelete");
        //     }
        //   }
        // }

        // if($permission['id'] == 4){
        //   if(count($user->cooperatives())){
        //     $user->cooperatives()->detach();
        //   }
        //   if (count($user->regionals())) {
        //     $user->regionals()->detach();            
        //   }
        // }
      // }


      $accounts = Account::where('user_id',$user->id)->get();
      // print_r("[");
      // print_r($accounts);
      // print_r("]");
      if (isset($accounts)) {
        // print_r("[entrou]");
        foreach ($accounts as $account) {
          $shipments = Shipment::where('account_id',$account->id)->get();
          if(isset($shipments)){
            foreach ($shipments as $shipment) {
              $shipment->account_id = null;
              if(!$shipment->save()){
                return $this->invalidOperation("backEnd.erro.shipment.edit");
              }
            }
          }

          $tickets = Ticket::where('account_id',$account->id)->get();
          if (isset($tickets)) {
            foreach ($tickets as $ticket) {
              $ticket->account_id = null;
              if(!$ticket->save()){
                return $this->invalidOperation("backEnd.erro.ticket.edit");
              }
            }
          }

          $requestsCollections = RequestCollection::where('account_id',$account->id)->get();
          if(isset($requestsCollections)){
            foreach ($requestsCollections as $requestCollection) {
              if(!$requestCollection->delete()){
                return $this->invalidOperation("backEnd.erro.requestCollection.delete");
              }
            }
          }

          $solicitations = Solicitation::where('account_id',$account->id)->get();
          if(isset($solicitations)){
            foreach ($solicitations as $solicitation) {
              if(!$solicitation->delete()){
                return $this->invalidOperation("backEnd.erro.solicitation.delete");
              }
            }
          }

          if(!$account->delete()){
            return $this->invalidOperation("backEnd.erro.account.delete");
          }
        }
      }
      
      $vehicles = Vehicle::where('user_id',$user)->get();
      if (isset($vehicles)) {
        foreach ($vehicles as $vehicle) {
          $vehicle->planProducts()->detach();

          $tickets = Ticket::where('vehicle_id',$vehicle->id)->get();
          if (isset($tickets)) {
            foreach ($tickets as $ticket) {
              $ticket->vehicle_id = null;
              if(!$ticket->save()){
                return $this->invalidOperation("backEnd.erro.ticket.edit");
              }
            }
          }

          $claims = Claim::where('vehicle_id',$vehicle->id)->get();
          if (isset($claims)) {
            foreach ($claims as $claim) {
              $claim->vehicle_id = null;
              if(!$claim->save()){
                return $this->invalidOperation("backEnd.erro.claim.edit");
              }
            }
          }

          $additionalBudgets = AdditionalBudget::where('vehicle_id',$vehicle->id)->get();
          if (isset($additionalBudgets)) {
            foreach ($additionalBudgets as $additionalBudget) {
              $additionalBudget->vehicle_id = null;
              if(!$claim->save()){
                return $this->invalidOperation("backEnd.erro.additionalBudget.edit");
              }
            }
          }

          $expenses = Expense::where('vehicle_id',$vehicle->id)->get();
          if (isset($expenses)) {
            foreach ($expenses as $expense) {
              $expense->vehicle_id = null;
              $expense->user_id = null;
              if(!$expense->save()){
                return $this->invalidOperation("backEnd.erro.expense.edit");
              }
            }        
          }
        }
      }

      $tickets = Ticket::where('associate_id',$user)->get();
      
      if(isset($tickets)){
        foreach ($tickets as $ticket) {
          $ticket->vehicle_id = null;
          if(!$ticket->save()){
            return $this->invalidOperation("backEnd.erro.ticket.edit");
          }
        }
      }
      
      $additionalBudgets = AdditionalBudget::where('associate_id',$user)->get();

      if(isset($additionalBudgets)){
        foreach ($additionalBudgets as $additionalBudget) {
          $additionalBudget->vehicle_id = null;
          if(!$additionalBudget->save()){
            return $this->invalidOperation("backEnd.erro.additionalBudget.edit");
          }
        }
        
      }

      $prices = Price::where('user_id',$user->id)->get();
      if (isset($prices)) {
        foreach ($prices as $price) {
          $price->user_id = null;
          if(!$price->save()){
            return $this->invalidOperation("backEnd.erro.price.edit");
          }
        }
      }

      $responsiblePrices = Price::where('responsible_id',$user->id)->get();
      if (isset($responsiblePrices)) {
        foreach ($responsiblePrices as $price) {
          $price->responsible_id = null;
          if(!$price->save()){
            return $this->invalidOperation("backEnd.erro.price.edit");
          }
        }
      }

      $UserSurveys = UserSurvey::where('user_id',$user->id)->get();
      if (isset($UserSurveys)) {
        foreach ($UserSurveys as $UserSurvey) {
          if(!$UserSurveys->delete()){
            return $this->invalidOperation("backEnd.erro.UserSurvey.delete");
          }
        }
      }
      
      $SendEmails =  SendEmail::where('user_id',$user->id)->get(); 
      if (isset($SendEmails)) {
        foreach ($SendEmails as $SendEmail) {
          if(!$SendEmail->delete()){
            return $this->invalidOperation("backEnd.erro.SendEmail.delete");
          }
        }
      }

      $Historys = History::where('user_id',$user->id)->get();
      if (isset($Historys)) {
        foreach ($Historys as $History) {
          $History->user_id = null;
          if(!$History->save()){
            return $this->invalidOperation("backEnd.erro.History.edit");
          }
        }
      }

      $Solicitations = Solicitation::where('user_id',$user->id)->get();
      if (isset($Solicitations)) {
        foreach ($Solicitations as $Solicitation) {
          $Solicitation->user_id = null;
          if(!$Solicitation->save()){
            return $this->invalidOperation("backEnd.erro.Solicitation.edit");
          }
        }
      }
      
      $Balances = Balance::where('user_id',$user->id)->get();
      if(isset($Balances)){
        foreach ($Balances as $Balance) {
          $Balance->user_id = null;
          if(!$Balance->save()){
            return $this->invalidOperation("backEnd.erro.Balance.edit");
          }
        }
      }

      $addressId = $user->address_id;

      if(count($user->regionals)){
        $user->regionals()->detach();
      }
      
      if(count($user->cooperatives)){
        $user->cooperatives()->detach();
      }
      
      if(count($user->permissions)){
        $user->permissions()->detach();
      }

      if (!$user->delete()) {
        return $this->invalidOperation("backEnd.erro.anexo.delete");
      }

      if (isset($addressId)) {
        $address = Address::find($addressId);
        if (!$address->delete()) {
          return $this->invalidOperation("backEnd.erro.address.delete");
        }
      }

      return $this->getJsonApiResponse([]);
    } catch (Exception $e) {
      return $this->errorHandle($e,mensagemFinal("excluirAnexo"));
    }
  }

}
