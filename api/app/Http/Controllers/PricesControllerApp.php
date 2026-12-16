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
use App\ImageSurvey;
use App\Design;
use App\History;

class PricesControllerApp extends Controller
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
          $include = $this->getInclude($request,Price::class);
          $parametros = $this->getParametros($request);
  
          $price = Price::findOrFail( (int) $id);
  
          if ($include) {
            $price->load($include);
          }
          
          return $this->getJsonApiResponse($price,$this->getInclude($request));
  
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

    public function cadastrar(Request $request){
        try {
            $jsonApiRequest = new JsonApiRequestService($request);
            $attributes = $jsonApiRequest->getAttributes();
            $relacionamentos = $jsonApiRequest->getRelationships();
            $parametros = $this->getParametros($request);
            $include = $this->getInclude($request,Price::class);
            $userRquest = $request->user();
            $dadosLog = [];
            $logRelacionamentos = [];
            $userDB = $relacionamentos["user"]['data'];
            // $imageSurveysDB = $relacionamentos["imageSurveys"]['data'];
            $vehicleDB = $relacionamentos["vehicle"]['data'];
            $addressDB = $userDB["relationships"]["address"]["data"];
            $cooperative = Cooperative::where('primary',true)->first();

            $price = new Price();

            $user = new User();
            $address = new Address();
            
            $address->cep = $addressDB['attributes']['cep'];
            $address->district = $addressDB['attributes']['district'];
            $address->number = $addressDB['attributes']['number'];
            $address->address = $addressDB['attributes']['address'];
            if(isset($addressDB["relationships"]["city"]["data"])){
                $address->city_id = $addressDB["relationships"]["city"]["data"]["id"];
            }
            if(isset($addressDB["relationships"]["state"]["data"])){
                $address->state_id = $addressDB["relationships"]["state"]["data"]["id"];
            }

            if(!$address->save()){
                return $this->invalidOperation("backEnd.erro.address.salvar");
            }

            $user->name = $userDB["attributes"]['name'];
            $user->email = $userDB["attributes"]['email'];
            $user->document = $userDB["attributes"]['document'];
            $user->birth_date = $userDB["attributes"]['birth_date'];
            $user->telephone = $userDB["attributes"]['telephone'];
            $user->accession = date("Y-m-d");
            $user->status = "cadastrado";
            $user->address_id = $address->id;
            $user->cooperative_id = $cooperative->id;
            if ($userDB["attributes"]['password'] && $userDB["attributes"]['passwordConfirm']) {
                if ($userDB["attributes"]['password'] == $userDB["attributes"]['passwordConfirm']) {
                    $user->password = md5($userDB["attributes"]['password']);
                }
            }

            if(!$user->save()){
                return $this->invalidOperation("backEnd.erro.user.salvar");
            }
            
            $permission = Permission::where('type','associado')->first();
            $user->permissions()->attach($permission->id);
            
            $vehicle = new Vehicle();
            $vehicle->plate = $vehicleDB["attributes"]['plate'];
            $vehicle->chassi = $vehicleDB["attributes"]['chassi'];
            $vehicle->year = $vehicleDB["attributes"]['year'];
            $vehicle->mode_use = $vehicleDB["attributes"]['mode_use'];
            $vehicle->due_date = $vehicleDB["attributes"]['due_date'];
            $vehicle->status = "cadastrado";
            if(isset($vehicleDB["relationships"]["regional"]["data"])){
                $vehicle->regional_id = $vehicleDB["relationships"]["regional"]["data"]["id"];
            }

            if(isset($vehicleDB["relationships"]["automaker"]["data"])){
                $vehicle->automaker_id = $vehicleDB["relationships"]["automaker"]["data"]["id"];
            }

            if(isset($vehicleDB["relationships"]["design"]["data"])){
                $vehicle->design_id = $vehicleDB["relationships"]["design"]["data"]["id"];
            }

            if(isset($vehicleDB["relationships"]["plan"]["data"])){
                $vehicle->plan_id = $vehicleDB["relationships"]["plan"]["data"]["id"];
            }

            $vehicle->user_id = $user->id;
            $vehicle->value_fipe = $vehicleDB["attributes"]['value_fipe'];

            if(!$vehicle->save()){
                return $this->invalidOperation("backEnd.erro.vehicle.salvar");
            }

            if (isset($vehicleDB['relationships']['planProducts']['data'])) {
                $planProductRelationships = $vehicleDB['relationships']['planProducts']['data'];

                $plansProductsIds = collect($planProductRelationships)->pluck("id")->toArray();
        
                $vehicle->planProducts()->attach($plansProductsIds);
            }

            $price->status = $attributes['status'];
            $price->order = $attributes['order'];
            $price->expiry_day = $attributes['expiry_day'];
            if (isset($relacionamentos["responsible"]["data"])) {
                $price->responsible_id = $relacionamentos["responsible"]["data"]["id"];
            }
            $price->user_id = $user->id;
            $price->vehicle_id  = $vehicle->id;

            if(!$price->save()){
                return $this->invalidOperation("backEnd.erro.price.salvar");
            }

            $historico = new History();
            $historico->mensagem = 'Iniciou uma cotação';
            $historico->date = date("Y-m-d");
            $historico->price_id = $price->id;
            $historico->user_id = $userRquest->id;

            if(!$historico->save()){
                return $this->invalidOperation("backEnd.erro.historico.salvar");
            }
            if (isset($relacionamentos["imageSurveys"]['data'])) {
                foreach ($relacionamentos["imageSurveys"]['data'] as $imageSurveyDB) {
                    $imageSurvey = new imageSurvey();
                    $imageSurvey->survey_id = $imageSurveyDB['relationships']['survey']['data']["id"];
                    $imageSurvey->base64 = $imageSurveyDB['attributes']['base64'];
                    $imageSurvey->price_id = $price->id;
                    if(!$imageSurvey->save()){
                        return $this->invalidOperation("backEnd.erro.imageSurvey.salvar");
                    }
                }
            }

            $resultado = Price::findOrFail( (int) $price->id);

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
            $include = $this->getInclude($request,Price::class);
            $userRquest = $request->user();
            $dadosLog = [];
            $logRelacionamentos = [];
            $userDB = $relacionamentos["user"]['data'];
            $imageSurveysDB = $relacionamentos["imageSurveys"]['data'];
            $vehicleDB = $relacionamentos["vehicle"]['data'];
            $addressDB = $userDB["relationships"]["address"]["data"];

            $price = Price::find($id);

            $mesagem = "Alterações feitas";

            if ($price->order != $attributes['order']) {
                $mesagem = 'Mudou a ordem de ' . $price->order . 'para' . $attributes['order'];
            }
    
            if ($price->status != $attributes['status']) {
                $mesagem = 'Mudou o status de ' . $price->status . 'para' . $attributes['status'];
            }
    
            $historico = new History();
            $historico->mensagem = $mesagem;
            $historico->date = date("Y-m-d");
            $historico->price_id = $id;
            if (isset($relacionamentos["responsible"]["data"]["id"])) {
                // $historico->user_id = $userRquest->id;
                $historico->user_id = $relacionamentos["responsible"]["data"]["id"];
            }

            if(!$historico->save()){
                return $this->invalidOperation("backEnd.erro.historico.salvar");
            }


            // ',user.address,user.address.state,user.address.city,vehicle,vehicle.automaker,vehicle.design,vehicle.plan,vehicle.planProducts,vehicle.regional,historys,historys.user,imageSurveys,imageSurveys.survey'
            $user = User::find($price->user_id);
            $address = Address::find($user->address_id);
            
            $address->cep = $addressDB['attributes']['cep'];
            $address->district = $addressDB['attributes']['district'];
            $address->number = $addressDB['attributes']['number'];
            $address->address = $addressDB['attributes']['address'];
            $address->city_id = $addressDB["relationships"]["city"]["data"]["id"];
            $address->state_id = $addressDB["relationships"]["state"]["data"]["id"];

            if(!$address->save()){
                return $this->invalidOperation("backEnd.erro.address.salvar");
            }

            $user->name = $userDB["attributes"]['name'];
            $user->email = $userDB["attributes"]['email'];
            $user->document = $userDB["attributes"]['document'];
            $user->birth_date = $userDB["attributes"]['birth_date'];
            $user->telephone = $userDB["attributes"]['telephone'];
            $user->status = "cadastrado";
            $user->address_id = $address->id;
            if ($userDB["attributes"]['password'] && $userDB["attributes"]['passwordConfirm']) {
                if ($userDB["attributes"]['password'] == $userDB["attributes"]['passwordConfirm']) {
                    $user->password = md5($userDB["attributes"]['password']);
                }
            }

            if(!$user->save()){
                return $this->invalidOperation("backEnd.erro.user.salvar");
            }
            // 'accession',
            // 'payment_form',
            // 'day_time',
            // 'signature',
            // 'image',
            // 'per_page',

            // 'cooperative_id'
            // permission
            $vehicle = Vehicle::find($price->vehicle_id);
            $vehicle->plate = $vehicleDB["attributes"]['plate'];
            $vehicle->chassi = $vehicleDB["attributes"]['chassi'];
            $vehicle->year = $vehicleDB["attributes"]['year'];
            $vehicle->mode_use = $vehicleDB["attributes"]['mode_use'];
            $vehicle->due_date = $vehicleDB["attributes"]['due_date'];
            $vehicle->status = "cadastrado";
            $vehicle->regional_id = $vehicleDB["relationships"]["regional"]["data"]["id"];
            $vehicle->user_id = $user->id;
            $vehicle->automaker_id = $vehicleDB["relationships"]["automaker"]["data"]["id"];
            $vehicle->design_id = $vehicleDB["relationships"]["design"]["data"]["id"];
            $vehicle->plan_id = $vehicleDB["relationships"]["plan"]["data"]["id"];
            $vehicle->value_fipe = $vehicleDB["attributes"]['value_fipe'];

            if(!$vehicle->save()){
                return $this->invalidOperation("backEnd.erro.vehicle.salvar");
            }

            if (isset($vehicleDB['relationships']['planProducts'])) {
                $planProductRelationships = $vehicleDB['relationships']['planProducts']['data'];

                $atuaisPlansProductsIds = $vehicle->planProducts->pluck('id')->toArray();
                $plansProductsIds = collect($planProductRelationships)->pluck("id")->toArray();
        
                $vehicle->planProducts()->detach($atuaisPlansProductsIds);
        
                $vehicle->planProducts()->attach($plansProductsIds);
            }

            $price->status = $attributes['status'];
            $price->order = $attributes['order'];
            $price->expiry_day = $attributes['expiry_day'];
            
            if (isset($relacionamentos["responsible"]["data"]["id"])) {
                $price->responsible_id = $relacionamentos["responsible"]["data"]["id"];
            }

            $price->user_id = $user->id;
            $price->vehicle_id  = $vehicle->id;

            if(!$price->save()){
                return $this->invalidOperation("backEnd.erro.price.salvar");
            }

            $imageSurveys = imageSurvey::where('price_id',$price->id)->get();
            
            foreach ($imageSurveys as $imageSurvey) {
                if (!$imageSurvey->delete()) {
                    return $this->invalidOperation("backEnd.erro.imageSurvey.delete");
                }
            }

            foreach ($imageSurveysDB as $imageSurveyDB) {
                $imageSurvey = new imageSurvey();
                $imageSurvey->survey_id = $imageSurveyDB['relationships']['survey']['data']["id"];
                $imageSurvey->base64 = $imageSurveyDB['attributes']['base64'];
                $imageSurvey->price_id = $price->id;
                if(!$imageSurvey->save()){
                    return $this->invalidOperation("backEnd.erro.imageSurvey.salvar");
                }
            }

            $resultado = Price::findOrFail( (int) $price->id);

            if ($include) {
                $resultado->load($include);
            }

            return $this->getJsonApiResponse($resultado,$this->getInclude($request));
        } catch (Exception $e) {
          return $this->errorHandle($e,mensagemFinal("cadastrarNota"));
        }
      }
      
   
}