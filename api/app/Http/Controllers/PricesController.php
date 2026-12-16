<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;

use App\Price;
use App\Address;
use App\Vehicle;
use App\User;
use App\Regional;
use App\Cooperative;
use App\Permission;
use App\History;
use App\ImageSurvey;




class PricesController extends Controller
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
    public function cadastrar(Request $request){
        try {
    
          $jsonApiRequest = new JsonApiRequestService($request);
          $attributes = $jsonApiRequest->getAttributes();
          $relacionamentos = $jsonApiRequest->getRelationships();
          $parametros = $this->getParametros($request);
          $include = $this->getInclude($request,Price::class);
          $dadosLog = [];
          $logRelacionamentos = [];
        //   print_r("teste1");
          $userDB = $relacionamentos["user"]['data'];
          $vehicleDB = $relacionamentos["vehicle"]['data'];
        
        //   print_r("teste2");
          $vehicle = Vehicle::where("plate",$vehicleDB["attributes"]["plate"])->first();
        //   print_r("teste3");
          $history = new History();
          
          if($vehicle->user_id){
            $user = User::find($vehicle->user_id);
            $price = Price::where("user_id",$vehicle->user_id)->first();
            $address = Address::find($user->address_id);
        }else{
            $address = new Address();
            $user = new User();
            $price = new Price();
            $price->order = "iniciado";
        }
        
        $permission = Permission::where('type',"associado")->first();

        if(isset($userDB["relationships"]["address"]["data"]["id"])){
            $address = Address::find($userDB["relationships"]["address"]["data"]["id"]);
        }else{
            if (isset($userDB["relationships"]["address"]["data"]["attributes"])) {
                if (!empty($userDB["relationships"]["address"]["data"]["relationships"]["city"])) {
                    $addressDB = $userDB["relationships"]["address"]["data"]["attributes"];
                    $city_id = $userDB["relationships"]["address"]["data"]["relationships"]["city"]["data"]["id"];
                    $state_id = $userDB["relationships"]["address"]["data"]["relationships"]["state"]["data"]["id"];
            
            
                    $address->number = $addressDB["number"];
                    $address->complement = $addressDB["complement"];
                    $address->address = $addressDB["address"];
                    $address->district = $addressDB["district"];
                    $address->cep = $addressDB["cep"];
                    $address->city_id = $city_id;
                    $address->state_id = $state_id;
                    
                    if(!$address->save()){
                        return $this->invalidOperation("backEnd.erro.address.salvar");
                    }
                }
            }
        }


        $user->document = $userDB["attributes"]['document'];
        $user->status = "recebido";
        $user->accession = date("Y-m-d");
        
        $user->address_id = $address->id;

        if(isset($userDB["relationships"]["regional"])){
            $vehicle->regional_id = $userDB["relationships"]["regional"]["id"];
            // $user->regional_id = $userDB["relationships"]["regional"]["id"];
        }
        if(isset($userDB["relationships"]["cooperative"])){
            $user->cooperative_id = $userDB["relationships"]["cooperative"]["id"];
        }

        if(isset($relacionamentos["responsible"])){
            $responsavel = User::findOrFail( (int) $relacionamentos["responsible"]['data']['id']);
            $vehicle->regional_id = $responsavel->regional_id;
            // $user->regional_id = $responsavel->regional_id;
            $user->cooperative_id = $responsavel->cooperative_id;
        }else{
            $regionalBase = null; 
            $cooperativeBase = null;

            $addresses = Address::where("city_id",$address->city_id)->get();
            foreach ($addresses as $value) {
                $RegionalAchada = Regional::where("address_id",$value->id)->first();
                $CooperativeAchado = Cooperative::where("address_id",$value->id)->first();
                if($RegionalAchada){
                    $regionalBase = $RegionalAchada; 
                }
                if($CooperativeAchado){
                    $cooperativeBase = $CooperativeAchado;
                }
            }
            if(!$regionalBase){
                $regionalBase = Regional::where("primary",true)->first();
            }
            if(!$cooperativeBase){
                $cooperativeBase = Cooperative::where("primary",true)->first();
            }
            
            $vehicle->regional_id = $regionalBase->id;
            // $user->regional_id = $regionalBase->id;
            $user->cooperative_id = $cooperativeBase->id;
        }

        if(!$user->save()){
            return $this->invalidOperation("backEnd.erro.user.salvar");
        }

        if(isset($user->permissions)){
            $necessario = true;
            foreach ($user->permissions as $permission) {
                if($permission->type == "associado"){
                    $necessario = false;
                }
            }
            if($necessario){
                $user->permissions()->attach($permission->id);
            }
        }else{
            $user->permissions()->attach($permission->id);
        }

        $vehicle->plate = $vehicleDB["attributes"]["plate"];
        $vehicle->year = $vehicleDB["attributes"]["year"];
        $vehicle->mode_use = $vehicleDB["attributes"]["mode_use"];
        $vehicle->automaker_id = $vehicleDB['relationships']['automaker']['data']["id"]; 
        $vehicle->design_id = $vehicleDB['relationships']['design']['data']["id"]; 
        $vehicle->user_id = $user->id; 
        
        if(!$vehicle->save()){
            return $this->invalidOperation("backEnd.erro.vehicle.salvar");
        }
        
        // permission_id user_id

        $price->vehicle_id = $vehicle->id;
        $price->status = "ativo";

        if (isset($attributes['order'])) {
            $price->order = $attributes['order'];
        }
        
        if(isset($relacionamentos["responsible"])){
            $price->responsible_id = $relacionamentos["responsible"]['data']['id'];
        }

        $price->user_id = $user->id;


        if (!$price->save()) {
        return $this->invalidOperation("backEnd.erro.price.salvar");
        }

        $userRquest = $request->user();
        
        $history->mensagem = "iniciou uma cotação";
        $history->date = date("Y-m-d");
        $history->price_id = $price->id; 

        if ($userRquest) {
            $history->user_id = $userRquest->id;  
        }else{
            $history->user_id = $user->id;
        }


        $resultado = Price::findOrFail( (int) $price->id);

        if ($include) {
            $resultado->load($include);
            // $resultado->with($include);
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

    public function editar(Request $request,$id){
        try {
    
          $jsonApiRequest = new JsonApiRequestService($request);
          $attributes = $jsonApiRequest->getAttributes();
          $relacionamentos = $jsonApiRequest->getRelationships();
          $parametros = $this->getParametros($request);
          $include = $this->getInclude($request,Price::class);
          $dadosLog = [];
          $logRelacionamentos = [];

        //   print_r($attributes);
        //   print_r($parametros);
        //   print_r($include);
          $price = Price::findOrFail($id);
        //   $price->load(['user','user.vehicles']);

        //   planProducts
        //   plan

        //   vehicles
        $price->order = $attributes['order'];
        
        $mesagem = "Alterações feitas";

        if ($price->order != $attributes['order']) {
            $mesagem = 'Mudou a ordem de ' . $price->order . 'para' . $attributes['order'];
        }

        if ($price->status != $attributes['status']) {
            $mesagem = 'Mudou o status de ' . $price->status . 'para' . $attributes['status'];
        }

        switch ($attributes['order']) {
            case 'dadosPessoal':
                $price->status = 'recebido';
            break;
            case 'planoSelect':
                $price->status = 'recebido';
            break;
            case 'dadosUsuario':
                $price->status = 'visto';
            break;
            case 'assinatura':
                $price->status = 'visto';
            break;
            case 'aguardandoPagamento':
                $price->status = 'finalizado';
            break;
            case 'esperando_configuracao':
                $price->status = "finalizado";
            break;
        }

        if(isset($relacionamentos['user'])){
            if(isset($relacionamentos['user']['data']['attributes']['name'])){
                $attrsUser = $relacionamentos['user']['data']['attributes'];
                // if ($attrsUser['password'] && $attrsUser['passwordConfirm']) {
                //     if ($attrsUser['password'] == $attrsUser['passwordConfirm']) {
                //         return $this->invalidOperation("backEnd.erro.user.senha");
                //     }
                // }
                
                $user = User::findOrFail($price->user_id);
                $user->name = $attrsUser['name'];
                $user->document = $attrsUser['document'];
                $user->telephone = $attrsUser['telephone'];
                $user->email = $attrsUser['email'];
                $user->status = $attrsUser['status'];
                $user->birth_date = $attrsUser['birth_date'];

                if (isset($attrsUser['signature'])) {
                    $user->signature = $attrsUser['signature'];
                    $price->order = "aguardandoPagamento";
                }
                
                if (isset($attrsUser["newPassword"])) {
                    $user->password = md5($attrsUser["newPassword"]);
                }

                if (!$user->save()) {
                    return $this->invalidOperation("backEnd.erro.user.salvar");
                }
            }

            if(isset($relacionamentos['vehicle'])){
                $vehicle = Vehicle::findOrFail($price->vehicle_id);
                $veiculoAchado = $relacionamentos['vehicle']['data'];
                $vehicle->status = $veiculoAchado['attributes']['status'];

                if (isset($veiculoAchado['relationships'])) {
                    $vehicleRelationships = $veiculoAchado['relationships'];
                    if (isset($vehicleRelationships['plan'])) {
                        $vehicle->plan_id = $vehicleRelationships['plan']['data']['id'];
                    }

                    if (isset($vehicleRelationships['planProducts'])) {
                        $planProductRelationships = $vehicleRelationships['planProducts']['data'];
    
                        $atuaisPlansProductsIds = $vehicle->planProducts->pluck('id')->toArray();
                        $plansProductsIds = collect($planProductRelationships)->pluck("id")->toArray();
                
                        $vehicle->planProducts()->detach($atuaisPlansProductsIds);
                
                        $vehicle->planProducts()->attach($plansProductsIds);
                    }

                }

                if (isset($attrsUser['signature'])) {
                    $vehicle->order = "aguardandoPagamento";
                }

                if (!$vehicle->save()) {
                    return $this->invalidOperation("backEnd.erro.vehicle.salvar");
                }
            }
        }

        if (!$price->save()) {
            return $this->invalidOperation("backEnd.erro.price.salvar");
        }

        if(isset($relacionamentos['imageSurveys'])){
            $imageSurveyAchados = ImageSurvey::where('price_id',$price->id)->get();
            if (count($imageSurveyAchados)) {
                foreach ($imageSurveyAchados as $imageSurveyAchado) {
                    $imageSurveyAchado->delete();
                }
            }
            if (count($relacionamentos['imageSurveys']['data'])) {
                foreach ($relacionamentos['imageSurveys']['data'] as $imageSurvey) {
                    $newImageSurvey = new ImageSurvey();
                    $newImageSurvey->base64 = $imageSurvey['attributes']['base64'];
                    $newImageSurvey->survey_id = $imageSurvey['relationships']['survey']['data']['id'];
                    $newImageSurvey->price_id = $price->id;
                    
                    if (!$newImageSurvey->save()) {
                        return $this->invalidOperation("backEnd.erro.imageSurvey.salvar");
                    }
                }
            }
        }
        
        $userRquest = $request->user();

        $newHistory = new History();

        $newHistory->mensagem = $mesagem;
        $newHistory->date = date("Y-m-d");
        $newHistory->price_id = $price->id;
        
        if ($userRquest) {
            $newHistory->user_id = $userRquest->id;  
        }else{
            $newHistory->user_id = $price->user_id;
            // $newHistory->user_id = $user->id;
        }

        if (!$newHistory->save()) {
            return $this->invalidOperation("backEnd.erro.vehicle.historySave");
        }

        $resultado = Price::findOrFail( (int) $price->id);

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
      
    public function visualizar(Request $request, $id){
        try {
          $includeSimple = $this->getInclude($request);
          $include = $this->getInclude($request,Price::class);
          $parametros = $this->getParametros($request);
  
          $price = Price::findOrFail( (int) $id);
  
          if ($include) {
            $price->load($include);
          }
  
          return $this->getJsonApiResponse($price,$include);
  
        } catch (Exception $e) {
          return $this->errorHandle($e, mensagemFinal("meuPrice"));
        }
    }
    public function listar(Request $request){
        try {

            $include = $this->getInclude($request,Price::class);
            $parametros = $this->getParametros($request);


            $query = Price::selectRaw(getCampos(Price::class,true));

            if ($parametros) {
                if (isset($parametros['status'])) {
                    $query->where('status',$parametros['status']);
                }
                if (isset($parametros['ordem'])) {
                    $query->orderBy($parametros['ordem'],"desc");
                }
            
            }

            if ($include) {
            $query->with($include);
            }

        //   if (isset($parametros['pesquisa']) && isset($parametros['campos'])) {
        //     $formatacao = [
        //       "referencia" => function($valor) {

        //         if (strpos($valor, "/") === false) {
        //           return false;
        //         }

        //         return parse_ref($valor);
        //       },
        //       "valor" => format_pesquisa_float(),
        //     ];

        //     $this->pesquisaQuery($parametros, $query,Leitura::class,$formatacao);
        //   }

        //   if (isset($parametros['tipo']) && isset($parametros['campo'])) {
        //       $this->ordenaQuery($query, $parametros, Leitura::class);
        //   }

            if (isset($parametros['paginacao'])) {
                $meta = $this->criaPaginacao($query, $parametros, Price::class);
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