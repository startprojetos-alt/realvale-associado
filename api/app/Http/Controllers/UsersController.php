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
use DB;

class UsersController extends Controller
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
        if($value->type == 'associado'){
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


  public function verificaSenha(Request $request){
    try {
      // valida presença de dados
      $post = $request->json();
      $password = $post->get('password');
      $user = $request->user();
      
      // print_r("[");
      // print_r($password);
      // print_r("]");
      if ($user->password != md5($password)) {
        throw new Exception("backEnd.erro.user.passwordNotEqual");
      }

      return response()->json(true,200);
    } catch (Exception $e) {
      return $this->errorHandle($e, mensagemFinal("authenticateUsuario"));
    }
  }
  
  public function atualizaSenha(Request $request){
    try {
      // valida presença de dados
      $post = $request->json();
      $password = $post->get('password');
      $user = $request->user();
      $usuario = User::find($user->id);
      
      // print_r("[");
      // print_r($password);
      // print_r("]");
      if ($user->password == md5($password)) {
        throw new Exception("backEnd.erro.user.passwordEqual");
      }

      $usuario->password = md5($password);

      if (!$usuario->save()) {
          return $this->invalidOperation("backEnd.erro.user.salvar");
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
        $includeSimple = $this->getInclude($request);
        $include = $this->getInclude($request,User::class);
        $parametros = $this->getParametros($request);

        $user = $request->user();

        $query = User::selectRaw(getCampos(User::class,true));

        if ($parametros) {
          if (isset($parametros['me'])) {
            $query->where("id",$user->id);
          }
        }

        if (isset($parametros['me'])) {
          $retorno = $query->first();
          if ($retorno) {
            $retorno->load(['permissions']);
            $valido = false;
            foreach ($retorno->permissions as $permission) {
              if ($permission->type == 'associado') {
                $valido = true;
              }
            }
            if (!$valido) {
              throw new Exception("backEnd.erro.user.notPermission");
            }
          }
        }else{
          $retorno = $query->get();
        }


        if ($include) {
          $retorno->load($include);
        }

        return $this->getJsonApiResponse($retorno,$includeSimple);
    } catch (Exception $e) {
      return $this->errorHandle($e, mensagemFinal("proprioUsuario"));
    }
  }
  
  public function editar(Request $request,$id){
    try {

      $jsonApiRequest = new JsonApiRequestService($request);
      $attributes = $jsonApiRequest->getAttributes();
      $relacionamentos = $jsonApiRequest->getRelationships();
      $parametros = $this->getParametros($request);
      $include = $this->getInclude($request,User::class);
      $dadosLog = [];
      $logRelacionamentos = [];

      $userRequest = $request->user();

      $user = User::findOrFail($id);
      
      if($userRequest->id != $user->id){
        throw new Exception("backEnd.erro.user.notAutorize");
      }

      $user->telephone = $attributes['telephone'];
      $user->email = $attributes['email'];

      $address = Address::find($relacionamentos['address']['data']['id']);
      
      $address->cep = $relacionamentos['address']['data']['attributes']['cep'];
      $address->district = $relacionamentos['address']['data']['attributes']['district'];
      $address->address = $relacionamentos['address']['data']['attributes']['address'];
      $address->number = $relacionamentos['address']['data']['attributes']['number'];
      $address->city_id = $relacionamentos['address']['data']['relationships']['city']['data']['id']; 
      $address->state_id = $relacionamentos['address']['data']['relationships']['state']['data']['id']; 

    if (!$user->save()) {
        return $this->invalidOperation("backEnd.erro.user.salvar");
    }

    if (!$address->save()) {
        return $this->invalidOperation("backEnd.erro.address.salvar");
    }

    $resultado = User::findOrFail( (int) $user->id);

    if ($include) {
        $resultado->load($include);
    }

    //   $dadosLog['relacionamentos'] = $logRelacionamentos;
    //   $dadosLog['administradora_id'] = $condominio->administradora_id;

    //   LogService::salvar(LogService::CADASTRAR,$user,$dadosLog);
    
      return $this->getJsonApiResponse($resultado,$this->getInclude($request));
    //   return $this->getJsonApiResponse($resultado,$this->getInclude($request));
    } catch (Exception $e) {
      return $this->errorHandle($e,mensagemFinal("cadastrarNota"));
    }
  }
    
  public function passwordRecover(Request $request){
    try {
      // valida presença de dados
      $post = $request->json();
      $email = $post->get('email');

      if (empty($email)) {
        throw new Exception("backEnd.erro.user.emailPresence");
      }

      $usuario = User::where("email",$email)->first();

      if (empty($usuario)) {
        throw new Exception("backEnd.erro.user.invalidEmail");
      }
      
      $mail = new SendEmail([
        "type"           => "passwordRecover",
        "token"          => md5(uniqid("LMW")),
        "user_id"        => $usuario->id,
        "email"          => $email,
      ]);

      $mail->save();

      $url = url_aplicativo( 'login/recuperar-senha' . "\\" . $mail->token );
      $data = [
        "nome" => $usuario->name,
        "url" => $url,
      ];

      try {
        Mail::to($email)->send(new UserRecoverPassword($data));
      } catch (Exception $e) {
        throw new Exception("backEnd.erro.user.sendEmail");
      }

      return response()->json(true,200);
    } catch (Exception $e) {
      return $this->errorHandle($e, mensagemFinal("authenticateUsuario"));
    }
  }
    
  public function changePassword(Request $request){
    try {
      // valida presença de dados
      $post = $request->json();
      $token = $post->get('token');
      $password = $post->get('password');
      $passwordConfirm = $post->get('passwordConfirm');

      if (empty($token)) {
        throw new Exception("backEnd.erro.user.token");
      }

      if (empty($password)) {
        throw new Exception("backEnd.erro.user.password");
      }

      if (empty($passwordConfirm)) {
        throw new Exception("backEnd.erro.user.passwordConfirm");
      }

      if ($password != $passwordConfirm) {
        throw new Exception("backEnd.erro.user.passwordEqual");
      }

      $sendEmail = SendEmail::where('token',$token)->first();
      
      if (!$sendEmail) {
        throw new Exception("backEnd.erro.user.emailConfirmado");
      }
      
      $usuario = User::find($sendEmail->user_id);

      if (empty($usuario)) {
        throw new Exception("backEnd.erro.user.invalidToken");
      }

      $usuario->password = md5($password);

      if (!$usuario->save()) {
          return $this->invalidOperation("backEnd.erro.user.save");
      }

      if (!$sendEmail->delete()) {
        return $this->invalidOperation("backEnd.erro.sendEmail.delete");
      }

      return response()->json(true,200);
    } catch (Exception $e) {
      return $this->errorHandle($e, mensagemFinal("authenticateUsuario"));
    }
  }
}
