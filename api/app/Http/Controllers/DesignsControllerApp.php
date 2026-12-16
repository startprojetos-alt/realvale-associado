<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;

use App\Design;
use App\GlobalConfigs;
use App\Vehicle;

class DesignsControllerApp extends Controller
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
    
      
    public function listar(Request $request){
      try {

        // -*- visualizar os dados iniciais para a logica
        $include = $this->getInclude($request,Design::class); // busca o parametro include da requisição
        $parametros = $this->getParametros($request); // busca todos os outros parametros da requisição
        // $user = $request->user(); // busca os dados do usuario logado
        // -*- variaveis de controle
        // $unica = false;
        // -*- inicia a consulta
        $query = Design::selectRaw(getCampos(Design::class,true));

        if(isset($parametros['automaker_id'])){
          $query->where('automaker_id',$parametros['automaker_id']);
        };

        if (isset($parametros['paginacao'])) {
          $meta = $this->criaPaginacao($query, $parametros, Design::class);
        }else{
            $meta = null;
        }

        $resultado = $query->get();
        
        if ($include) {
          $resultado->load($include);
        }
        
        return $this->getJsonApiResponse($resultado,$this->getInclude($request),$meta);

      } catch (Exception $e) {
        return $this->errorHandle($e, mensagemFinal("listarDesign"));
      }

    }
    public function buscaPlaca(Request $request){
      try {
        
        $parametros = $this->getParametros($request); // busca todos os outros parametros da requisição
        $globalConfigs = GlobalConfigs::selectRaw(getCampos(GlobalConfigs::class,true))->first();
        $designQuery = Design::selectRaw(getCampos(Design::class,true));
        $Vehicle = new Vehicle();
        // $url = "https://consulta-fipe-pela-placa.p.rapidapi.com/fipe/" . $parametros['plate'];
        $url = "https://api.placafipe.xyz/getplacafipe";
        $curl = curl_init();
        $data = "{\"placa\": \"{$parametros['plate']}\",\"token\": \"{$globalConfigs->token}\"}";
        
        // curl_setopt_array($curl, [
        //   CURLOPT_URL => $url,
        //   CURLOPT_RETURNTRANSFER => true,
        //   CURLOPT_FOLLOWLOCATION => true,
        //   CURLOPT_ENCODING => "",
        //   CURLOPT_MAXREDIRS => 10,
        //   CURLOPT_TIMEOUT => 30,
        //   CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        //   CURLOPT_CUSTOMREQUEST => "GET",
        //   CURLOPT_HTTPHEADER => [
        //     "X-RapidAPI-Host: consulta-fipe-pela-placa.p.rapidapi.com",
        //     "X-RapidAPI-Key: " . $globalConfigs->token 
        //   ],
        // ]);

        // $response = curl_exec($curl);
        // $err = curl_error($curl);

        // curl_close($curl);
      
        // if ($err) {
        //   throw new Exception("backEnd.erro.price.invalidPlace");
        // }
        // "{\"placa\": \"ABC1234\",\"token\": \"aqui_vai_o_token\"}"

        // var_dump($data);

        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_POST, 1);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
        
        $headers = array();
        $headers[] = 'Content-Type: application/json';
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        
        $result = curl_exec($curl);

        if (curl_errno($curl)) {
            echo 'Error:' . curl_error($curl);
        }
        curl_close($curl);

        $veiculo = json_decode($result);
        
        if(!$veiculo){
          throw new Exception("backEnd.erro.price.apiInative",404);
        }
        
        if(!$veiculo->fipe[0]){
          throw new Exception("backEnd.erro.price.apiInative",404);
        }

        $designQuery->where("fipe",remove_pontuacao($veiculo->fipe[0]->codigo_fipe))->with("automaker");

        // $designQuery->where("fipe","0151661")->with("automaker");
        $design = $designQuery->first();
          // print_r($design);
        return [
          'design' => $design,
          'automaker' => $design->automaker,
          // 'valor' => format_float(50000)
          'valor' => format_float($veiculo->fipe[0]->valor)
        ];
      } catch (Exception $e) {
        return $this->errorHandle($e, mensagemFinal("buscaPlaca"));
      }
    }
    
    public function visualizar(Request $request, $id){
      try {
  
        $parametros = $this->getParametros($request);
        $include = $this->getInclude($request);
  
        $resultado = Design::findOrFail( (int) $id);
  
        if ($include) {
          $resultado->load($include);
        }
  
        if (!$resultado) {
          return $this->invalidOperation("backEnd.erro.design.ausente");
        }
  
        return $this->getJsonApiResponse($resultado,$this->getInclude($request));
  
      } catch (Exception $e) {
        return $this->errorHandle($e, mensagemFinal("visualizarDesign"));
      }
    }

    
    public function cadastrar(Request $request){
      try {
          $jsonApiRequest = new JsonApiRequestService($request);
          $attributes = $jsonApiRequest->getAttributes();
          $relacionamentos = $jsonApiRequest->getRelationships();
          $parametros = $this->getParametros($request);
          $include = $this->getInclude($request,Design::class);
          $userRquest = $request->user();
          $dadosLog = [];
          $logRelacionamentos = [];
          // $userDB = $relacionamentos["user"]['data'];
          
          if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'])) {
            throw new Exception("backEnd.erro.user.notPermission");
          }
          
          $designFipe = Design::where('fipe',$attributes['fipe'])->first();
          
          if ($designFipe) {
            throw new Exception("backEnd.erro.desing.fipeRepet");
          }

          $design = new Design();
          
          $design->name = $attributes['name'];
          $design->status = $attributes['status'];
          $design->fipe = $attributes['fipe'];
          $design->fuel = $attributes['fuel'];
          $design->type = $attributes['type'];
          $design->period = $attributes['period'];

          $design->automaker_id = $relacionamentos['automaker']['data']['id'];

          if(!$design->save()){
            return $this->invalidOperation("backEnd.erro.design.salvar");
          }
          
          $resultado = Design::findOrFail( (int) $design->id);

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
          $include = $this->getInclude($request,Design::class);
          $userRquest = $request->user();
          $dadosLog = [];
          $logRelacionamentos = [];
          // $userDB = $relacionamentos["user"]['data'];
          
          if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'])) {
            throw new Exception("backEnd.erro.user.notPermission");
          }

          $designFipe = Design::where('fipe',$attributes['fipe'])->where("id","!=",$id)->first();
          
          if ($designFipe) {
            throw new Exception("backEnd.erro.desing.fipeRepet");
          }

          $design = Design::find($id);
          
          $design->name = $attributes['name'];
          $design->status = $attributes['status'];
          $design->fipe = $attributes['fipe'];
          $design->fuel = $attributes['fuel'];
          $design->type = $attributes['type'];
          $design->period = $attributes['period'];

          $design->automaker_id = $relacionamentos['automaker']['data']['id'];

          if(!$design->save()){
            return $this->invalidOperation("backEnd.erro.design.salvar");
          }

          $resultado = Design::findOrFail( (int) $design->id);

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
          $include = $this->getInclude($request,Design::class);
          $userRequest = $request->user();

          if (!($userRequest->pegaPermissoes()['is_administrador'] || $userRequest->pegaPermissoes()['is_funcionario'])) {
              throw new Exception("backEnd.erro.user.notPermission");
          }

          $design = Design::findOrFail($id);
          if(isset($design->priceTables)){
            $design->priceTables()->detach();
          }

          $vehicles = Vehicle::where('design_id',$design->id)->get();
          if(isset($vehicles)){
            foreach ($vehicles as $vehicle) {
              $vehicle->design_id = null;
              if(!$vehicle->save()){
                return $this->invalidOperation("backEnd.erro.vehicle.edit");
              }
            }
          }

          if (!$design->delete()) {
              return $this->invalidOperation("backEnd.erro.design.delete");
          }
          
          return $this->getJsonApiResponse([]);
      } catch (Exception $e) {
        return $this->errorHandle($e,mensagemFinal("excluirAnexo"));
      }
    }
}
