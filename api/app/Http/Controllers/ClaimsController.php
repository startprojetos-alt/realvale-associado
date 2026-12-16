<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;

use App\Claim;
use App\Address;
use App\ClaimImage;

class ClaimsController extends Controller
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
            $include = $this->getInclude($request,Claim::class);
            $dadosLog = [];
            $logRelacionamentos = [];
            

            $claim = new Claim();
            
            if (isset($attributes['code'])) {
                $claim->code = $attributes['code'];
            }else{
                $lastClaim = Claim::orderBy('code','desc')->first();
                $claim->code = ($lastClaim->code + 1);
            }

            $claim->person = $attributes['person'];
            $claim->telephone = $attributes['telephone'];

            $claim->status = 'solicitado';
            $claim->latitude = $attributes['latitude'];
            $claim->longitude = $attributes['longitude'];
            $claim->victim_cause = $attributes['victim_cause'];
            $claim->date = date("Y-m-d");
            
            // $claim->participation = $attributes['participation'];
            // $claim->total = $attributes['total'];
            // $claim->legal_status = $attributes['legal_status'];

            if(isset($relacionamentos["provider"])){
                $claim->provider_id = $relacionamentos["provider"]["data"]["id"];
            }

            if(isset($relacionamentos["address"])){
                $address = new Address();
                $addressDB = $relacionamentos["address"]["data"]["attributes"];
                $city_id = $relacionamentos["address"]["data"]["relationships"]["city"]["data"]["id"];
                $state_id = $relacionamentos["address"]["data"]["relationships"]["state"]["data"]["id"];
        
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

                $claim->address_id = $address->id;
            }
            if(isset($relacionamentos["vehicle"])){
                $claim->vehicle_id = $relacionamentos["vehicle"]["data"]["id"];
            }

            if(isset($relacionamentos["event"])){
                $claim->event_id = $relacionamentos["event"]["data"]["id"];
            }

            if (!$claim->save()) {
                return $this->invalidOperation("backEnd.erro.claim.salvar");
            }

            if(isset($relacionamentos["claimImages"]["data"])){
                foreach ($relacionamentos["claimImages"]["data"] as $claimImageDB) {
                    $claimImage = new ClaimImage();
                    $claimImage->claim_id = $claim->id;
                    $claimImage->reference_image_id = $claimImageDB["relationships"]["referenceImage"]["data"]["id"];
                    $claimImage->blob = $claimImageDB["attributes"]['blob'];
                      
                    if(!$claimImage->save()){
                      return $this->invalidOperation("backEnd.erro.claimImage.salvar");
                    }
                }
            }

            $resultado = Claim::findOrFail( (int) $claim->id);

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

      

}