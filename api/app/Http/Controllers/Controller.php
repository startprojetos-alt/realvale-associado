<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller as BaseController;
use App\Services\JsonApiResponseService;
use App\Services\JsonApiErrorService;
use Exception;
use App\Vehicle;
use App\User;
use App\PriceTable;
use App\Table;
use App\GlobalConfigs;
use DB;


class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
    
    public function errorHandle($e,$detalhes = null){

        $status = (int) $e->getCode();
  
        if (!$status) {
          $status = 500 ;
        }
  
        if ($status > 500) {
          $status = 500;
        }
  
        if ($status <= 100) {
          $status = 500;
        }
  
        $erroService = new JsonApiErrorService($e,$status,$detalhes);
        $status = $erroService->status;
        $errors = $erroService->getErrors();
  
        // $usuario = Auth::user();
  
        $errors_mensage = [];
        $errors_mensage["exeption_mensage"] = $e->getMessage();
        $errors_mensage["errors"] = $errors;
  
        foreach ($errors as &$erro) {
  
          if ($detalhes) {
            $errors_mensage["detalhes"] = $e->getMessage();
          }
  
        //   $returnReport = ReporterController::simpleReport([
        //     "usuario_id" => $usuario ? $usuario->id : null,
        //     "data" => json_encode($errors_mensage)
        //   ]);
  
        //   $erro[0]->id = $returnReport->id;
        }
  
        s_log($errors,'error');
  
        return response()->json($errors,$status)->header('Content-Type','application/json');
        // $this->response
        //             ->withHeaders($headers)
        //             ->setStatusCode($status)
        //             ->setContent($errors);
      }

    /**
     *
     *
     * cria a paginação para ser usada no controller
     *
     *
     */

    public function criaPaginacao($query, $parametros, $modelClass,$perPage = null){
      $tabela = $modelClass::TABELA;

      $usuario = Auth::user();

      if(!$perPage){
        $perPage = $usuario->per_page; 
      }

      if (empty($usuario)) {
        throw new Exception("backEnd.erro.usuario.ausente",404);
      }

      if (isset($parametros['paginacao'])) {
          //verifica se a paginação foi solicitada
        $total = $query->count($tabela . ".id");
        
        $quantidadePaginas = ceil($total / $perPage);
          //verifica quantas paginas vão existir
        if (isset($parametros['pgAtual'])) {
            //verifica se nao esta na primeira pagina
          $parametros['pgAtual'] = intval($parametros['pgAtual']);
          if ($parametros['pgAtual'] <= $quantidadePaginas) {
              //exibi a quantidade correta por pagina
            $query->offset(($parametros['pgAtual'] - 1) * $perPage);
          }
        } else {
          $parametros['pgAtual'] = 1;
        }
        $query->limit($perPage);
        return (object) array( 'paginas'  => $quantidadePaginas,'total'  => $total, 'pgAtual' => $parametros['pgAtual']);
      }else{
        return null;
      }
    }
    
    public function geraHtmlPdf($document,$valores){
      $valorTotal = 0;
      $htmlLinha = '<div style="font-size: 0.8rem;">';
      $user = null;
      $vehicle = null; 
      $linhas = [];

      $GlobalConfigs = GlobalConfigs::selectRaw(getCampos(GlobalConfigs::class,true))->first();
      if (isset($valores['user_id'])) {
        $user = User::find($valores['user_id'])->load(['address','address.state','address.city']);
      }
      
      if (isset($valores['vehicle_id'])) {
        $vehicle = Vehicle::find($valores['vehicle_id'])->load(['design','automaker','plan','planProducts','planProducts.product','user','user.address','user.address.state','user.address.city']);
        // $user = User::find($vehicle->user_id);
      }
      // $document->load(['docGroups','docGroups.group','docGroups.group.lines','lines']);

      if(isset($document->docGroups)){
        foreach ($document->docGroups as $docGroup) {
          $linhasGrupo = [];
          foreach ($docGroup->group->lines as $line) {
            $linhasGrupo[$line->order] = $line;
          }
          $linhas[$docGroup->order] = $linhasGrupo; 
        }
      }

      if (isset($document->lines)) {
        foreach ($document->lines as $line) {
          $linhas[$line->order] = $line;
        }
      }
      
      foreach ($linhas as $index => $grupLine) {
        if(is_array($grupLine)){
          $htmlLinha = $htmlLinha . '<div style="display: block;align-items: end;">'; 
          // $htmlLinha = $htmlLinha . '<div style="display: -webkit-box;display: flex;align-items: end;flex-flow: wrap;webkit-flex-flow: wrap;flex-wrap: wrap;-webkit-flex-wrap: wrap;">'; 
          // 
          $ignora = false;
          $somaWidth = 0;
          foreach ($grupLine as $index2 => $line) {
            

            $isFlex = false;
            if ($ignora) {
              $ignora = false;
            }else{

              if($line->text == '{products.product}'){
                if($grupLine[$index + 1]->text == '{products.valor}'){
                  $ignora = true;
                  if ($vehicle) {
                    $PricesRegionals = DB::table('price_table_regional')->where("regional_id",$vehicle->regional_id)->get('price_table_id')->pluck('price_table_id')->all();
                    $priceTableDesigns = DB::table('price_table_designs')->where("design_id",$vehicle->design_id)->get('price_table_id')->pluck('price_table_id')->all();
                    $priceTableId = array_not_unique(array_merge($PricesRegionals, $priceTableDesigns));
                    $priceTable = PriceTable::whereIn("id",$priceTableId)->where('driver',(($vehicle->mode_use == "empresa") ? true : false))->get('id')->pluck('id')->all();
      
                    $table = Table::selectRaw(getCampos(Table::class,true))->where("start_range", "<=", $vehicle->value_fipe)->where("end_range",">=",$vehicle->value_fipe)->whereIn("price_table_id",$priceTable)->first();
      
                    $valorBase = $table->value_monthly + $vehicle->plan->additional_value;
                    
                    if ($table->type_monthly == 'porcentagem') {
                      $valorBase = number_format(( ($vehicle->value_fipe / 100) * $table->value_monthly ), 2, '.', "") + $vehicle->plan->additional_value;
                    }
      
                    foreach ($vehicle->planProducts as $planProduct) {

                      $valor = $planProduct->value; 
                      if($planProduct->format != 'fixo'){
                        $valor = ($planProduct->value * $valorBase) / 100;
                      }
                      $valorTotal = $valorTotal + $valor;
                      
                      $htmlLinha = $htmlLinha . '<div style="min-height: 1rem;display: flex;border-bottom: solid 1px #f0efef;border-top: solid 1px #f0efef; width: 100%;">
                        <div style=" float: left;width: '. $line->size  .'%;">
                        ' . $planProduct->product->name . '
                        </div>
                        <div style=" float: left;width: '. $grupLine[$index + 1]->size  .'%;">
                          ' . format_money($valor) . '
                        </div>
                      </div>';
                      
                      // $htmlLinha = $htmlLinha . '<div style="display: flex;border-bottom: solid 1px #f0efef;border-top: solid 1px #f0efef; width: 100%;">
                      //   <div style=" width: '. $line->size  .'%;">
                      //   ' . $planProduct->product->name . '
                      //   </div>
                      //   <div style=" width: '. $grupLine[$index + 1]->size  .'%;">
                      //     ' . format_money($valor) . '
                      //   </div>
                      // </div>';
                      
                      
                    }
                  }
                }
    
              }else{
                if($somaWidth == 0){
                  $htmlLinha = $htmlLinha . '<div style="width: 100%;min-height: 1rem;display: flex;">'; 
                  // $htmlLinha = $htmlLinha . '<div style="width: 100%;display: flex;display:inline-flex;display:-webkit-box;display:-webkit-inline-box;">'; 
                }
                $somaWidth = $somaWidth + $line->size;
                  switch ($line->type) {
                    case 'text':
                      $htmlLinha = $htmlLinha . '<div style="'; 
                    break;
                    case 'space':
                      $htmlLinha = $htmlLinha . '<div style="min-height: 1rem;'; 
                    break;
                    case 'logo':
                      $htmlLinha = $htmlLinha . '<img src="' . $GlobalConfigs->base64 . '" style=" " >'; 
                    break;
                    case 'title':
                      $htmlLinha = $htmlLinha . '<div style="background: #f0efef !important;padding: 4px 0 !important;font-weight: bold;margin: 10px 0;'; 
                    break;
                    case 'info':
                      $htmlLinha = $htmlLinha . '<div style="'; 
                    break;
                    case 'strong':
                      $htmlLinha = $htmlLinha . '<div style="'; 
                    break;
                    case 'assinatura':
                      $htmlLinha = $htmlLinha . '<div style="';
                    break;
                    case 'assinatura_impresa':
                      $htmlLinha = $htmlLinha . '<div style="';
                    break;
                  }
      
                  if($line->type != 'logo'){
      
                    if($line->direction){
                      $htmlLinha = $htmlLinha . 'text-align: ' . $line->direction . ';';
                    }
      
                    if($line->font){
                      $htmlLinha = $htmlLinha . 'font-size: ' . $line->font . 'px;';
                    }
      
                    if($line->color){
                      $htmlLinha = $htmlLinha . 'color: ' . $line->color . ';';
                    }
      
                    if($line->size){
                      // if($line->size != 100){
                      //   $htmlLinha = $htmlLinha . "float: left;";
                      // }
                      // if($line->type == 'info'){
                      //   // $htmlLinha = $htmlLinha . 'width: calc(' . $line->size . '% - (10px + 1px + 1px));';
                      //   $htmlLinha = $htmlLinha . 'width: ' . $line->size . '%;';
                      // }else{
                      // }
                      $htmlLinha = $htmlLinha . 'box-sizing: border-box;width: ' . $line->size . '%;';
                      
                    }
      
                    if($line->borderTop){
                      $htmlLinha = $htmlLinha . 'border-top: solid 1px #f0efef;';
                      
                    }
      
                    if($line->borderRight){
                      $htmlLinha = $htmlLinha . 'border-right: solid 1px #f0efef;';
                    }
      
                    if($line->borderBottom){
                      $htmlLinha = $htmlLinha . 'border-bottom: solid 1px #f0efef;';
                    }
      
                    if($line->borderLeft){
                      $htmlLinha = $htmlLinha . 'border-left: solid 1px #f0efef;';
                    }
                    
                  }
    
                  $texto = $line->text;
                  $title = $line->title;
      
                  if(str_contains($line->text,'{')){
                    if ($vehicle) {
                      $texto = str_replace([
                        "{user.name}",
                        "{user.doc}",
                        "{user.dateCreate}",
                        "{user.address.address}",
                        "{user.address.number}",
                        "{user.address.district}",
                        "{user.address.cep}",
                        "{user.address.state}",
                        "{user.address.city}",
                        "{user.document}",
                        "{vehicle.plate}",
                        "{vehicle.engine_capacity}",
                        "{vehicle.value_fipe}",
                        "{vehicle.year}",
                        "{vehicle.automaker}",
                        "{vehicle.design}",
                        "{vehicle.plan}",
                        "{vehicle.chassi}",
                        "{vehicle.mode_use}",
                        "{plan.valorTotal}",
                      ],[
                        $vehicle->user->name,
                        format_doc($vehicle->user->document),
                        date("d/m/Y", strtotime($vehicle->user->created_at)),
                        $vehicle->user->address->address,
                        $vehicle->user->address->number,
                        $vehicle->user->address->district,
                        $vehicle->user->address->cep,
                        $vehicle->user->address->state->name,
                        $vehicle->user->address->city->name,
                        ("CPF: " . format_doc($vehicle->user->document)),
                        $vehicle->plate,
                        $vehicle->engine_capacity,
                        $vehicle->value_fipe,
                        $vehicle->year,
                        $vehicle->automaker->name,
                        $vehicle->design->name,
                        $vehicle->plan->name,
                        $vehicle->chassi,
                        $vehicle->mode_use,
                        format_money($valorTotal)
                      ], $line->text);
                    }else if($user){
                      $texto = str_replace([
                        "{user.name}",
                        "{user.doc}",
                        "{user.dateCreate}",
                        "{user.address.address}",
                        "{user.address.number}",
                        "{user.address.district}",
                        "{user.address.cep}",
                        "{user.address.state}",
                        "{user.address.city}",
                        "{user.document}"
                      ],[
                        $user->name,
                        format_doc($user->document),
                        date("d/m/Y", strtotime($user->created_at)),
                        $user->address->address,
                        $user->address->number,
                        $user->address->district,
                        $user->address->cep,
                        $user->address->state->name,
                        $user->address->city->name,
                        ("CPF: " . format_doc($user->document)),
                      ], $line->text);
                    }  
                  }
    
                  if(str_contains($line->title,'{')){
                    if(isset($parametros['vehicle'])){
                      $title = str_replace([
                        "{user.name}",
                        "{user.doc}",
                        "{user.dateCreate}",
                        "{user.address.address}",
                        "{user.address.number}",
                        "{user.address.district}",
                        "{user.address.cep}",
                        "{user.address.state}",
                        "{user.address.city}",
                        "{vehicle.plate}",
                        "{vehicle.engine_capacity}",
                        "{vehicle.value_fipe}",
                        "{vehicle.year}",
                        "{vehicle.automaker}",
                        "{vehicle.design}",
                        "{vehicle.plan}",
                        "{vehicle.chassi}",
                        "{vehicle.mode_use}",
                        "{plan.valorTotal}",
                        "{user.document}"
                      ],[
                        $vehicle->user->name,
                        format_doc($vehicle->user->document),
                        date("d/m/Y", strtotime($vehicle->user->created_at)),
                        $vehicle->user->address->address,
                        $vehicle->user->address->number,
                        $vehicle->user->address->district,
                        $vehicle->user->address->cep,
                        $vehicle->user->address->state->name,
                        $vehicle->user->address->city->name,
                        $vehicle->plate,
                        $vehicle->engine_capacity,
                        $vehicle->value_fipe,
                        $vehicle->year,
                        $vehicle->automaker->name,
                        $vehicle->design->name,
                        $vehicle->plan->name,
                        $vehicle->chassi,
                        $vehicle->mode_use,
                        format_money($valorTotal),
                        ("CPF: " . format_doc($vehicle->user->document))
                      ], $line->title);
                    }else if($user){
                      $title = str_replace([
                        "{user.name}",
                        "{user.doc}",
                        "{user.dateCreate}",
                        "{user.address.address}",
                        "{user.address.number}",
                        "{user.address.district}",
                        "{user.address.cep}",
                        "{user.address.state}",
                        "{user.address.city}",
                        "{user.document}"
                      ],[
                        $user->name,
                        format_doc($user->document),
                        date("d/m/Y", strtotime($user->created_at)),
                        $user->address->address,
                        $user->address->number,
                        $user->address->district,
                        $user->address->cep,
                        $user->address->state->name,
                        $user->address->city->name,
                        ("CPF: " . format_doc($user->document))
                      ], $line->title);
                    }    
                  }
                  
                  if($line->type != 'logo'){
                    if($line->type == 'info'){
                      $htmlLinha = $htmlLinha . '" ><div style="font-weight: bold;">'. $title . ':</div><div>' . $texto . '</div></div>';
                    }else if($line->type == 'assinatura'){
                      $htmlLinha = $htmlLinha . 'padding: 0 10%;" >' . (($line->url)?'<img style="width: 100%;min-height: 80px;" src="' . $line->url . '"/>':'<div style="width: 30%;min-height: 80px;"></div>') . '<div style="border-bottom: solid 1px #000;"></div><div>' . $texto . '</div><div>' . $title . '</div>' . '</div>';
                    }else if($line->type == 'assinatura_impresa'){
                      $htmlLinha = $htmlLinha . 'padding: 0 10%;" >' . '<img style="width: 100%;min-height: 80px;" src="' . $GlobalConfigs->assinatura . '"/>' . '<div style="border-bottom: solid 1px #000;"></div><div>' . $texto . '</div><div>' . $title . '</div>' . '</div>';
                    }else{
                      $texto = $texto;
                      $htmlLinha = $htmlLinha . '" >'. $texto . '</div>';
                    }
                  }
                  if($somaWidth >= 99){
                    $htmlLinha = $htmlLinha . '</div>'; 
                  }
                }
              }
              if($somaWidth >= 99){
                $somaWidth = 0;
              }
          }
          
          $htmlLinha = $htmlLinha . '</div>'; 
        }else{
          $line = $grupLine;
        }
















        
      }

      $htmlLinha = $htmlLinha . '</div>';
    //   $htmlLinha = '<div style="margin-top: 0;margin-bottom: 2px;display: flex;justify-content: space-between;">
    //   <div id="name" style="order: 2;text-align: center;">
    //     <h2>
    //       Centered Text
    //     </h2>
    //   </div>
    //   <div id="links" style="order: 1;float: left;text-align: left;">
    //     <h3>
    //     Left Line 1
    //     <br>
    //     Left Line 2
    //     </h3>
    //   </div>
    //   <div id="contact" style="order: 3;float: right;text-align: right;">
    //     <h3>
    //     Right Line 1
    //     <br>
    //     Right Line 2
    //     </h3>
    //   </div>
    // </div>
    // </div style="clear: both;"></div>';
      return $htmlLinha;
    }


    public function getJsonApiResponse($model,$include = null,$meta = null){

        $dados = [];
        $dados["model"] = $model;
        $dados["include"] = $include;
        $dados["meta"] = $meta;
  
          // serviço abstrai a importação dos model e schema.
          // isso obriga que os schema tenham um nome relacionado com seu dado model
        $responseService = new JsonApiResponseService($dados);
        $result = $responseService->getResponse();
  
        $headers = ['Content-Type' => 'application/json'];
  
        // $usuario = Auth::user();
        $usuario = false;
  
        if ($usuario) {
  
          if ($usuario->should_update()) {
            $headers['Session-Update'] = true;
            $headers['Access-Control-Expose-Headers'] = "Session-Update";
  
              // verifica parametro de atualização para que n se repita a request
              // se existe deve desativar a atualização, pois o dado sistema foi atualizado
            $usuario->atualizarCacheSessao();
            $usuario->change_should_update(false); // ta uma merda com isso;
          }
  
          if ($usuario->should_unload()) {
            _log("shuld unload for removido e notificado id:".$usuario->id);
            $headers['Session-Unload'] = true;
            $headers['Access-Control-Expose-Headers'] = "Session-Unload";
  
              // verifica parametro de delogar para que n se repita a request
              // se existe deve desativar o delogar, pois o dado sistema foi atualizado
            $usuario->atualizarCacheSessao();
            $usuario->change_should_unload(false); // ta uma merda com isso;
          }
  
        }
  
        return $this->response
        ->withHeaders($headers)
        ->setStatusCode(200)
        ->setContent($result);
      }

    public function getInclude($request, $modelClass = null){

        $query = $request->query();
  
        if (isset($query['include'])) {
          $retorno = explode(",", $query['include']);
  
          if ($modelClass) {
  
            if (!defined("$modelClass::LISTA_RELACIONAMENTOS_MODEL")) {
              throw new Exception("faltando constante de relacionamentos em $modelClass", 500);
            }
  
            $relationsListModelOriginal = $modelClass::LISTA_RELACIONAMENTOS_MODEL;
  
            foreach ($retorno as $key => $value) {
  
              $includes = explode(".", $value);
              $modelCounts = count($includes);
              $relationString = null;
  
              if (!isset($relationsListModelOriginal[$includes[0]])) {
                throw new Exception("faltando configuracao de relacionamento ".$includes[0]." no model $modelClass",500);
              }
  
              $primeiraClass = $relationsListModelOriginal[$includes[0]];
  
              if (!defined("$primeiraClass::LISTA_RELACIONAMENTOS_MODEL")) {
                throw new Exception("faltando constante de relacionamentos em $primeiraClass ", 500);
              }
  
              $listaTemp = $primeiraClass::LISTA_RELACIONAMENTOS_MODEL;
  
              // para cada realcionamento no item de include
              foreach ($includes as $index => $relacionamento) {
  
                if ($modelCounts > 2) {
  
                  if ($index == $modelCounts - 1) {
  
                    $relationClass = $includes[count($includes) - 1];
                    $relationString = $listaTemp[$relationClass];
  
                  } else {
  
                    if ($index != 0) {
  
                      if (!isset($listaTemp[$relacionamento])) {
                        throw new Exception("faltando configuracao do relacionamento $relacionamento no model $modelClass",500);
                      }
  
                      if (!defined($listaTemp[$relacionamento]."::LISTA_RELACIONAMENTOS_MODEL")) {
                        throw new Exception("faltando constante de relacionamentos em ".$listaTemp[$relacionamento], 500);
                      }
  
                      $listaTemp = $listaTemp[$relacionamento]::LISTA_RELACIONAMENTOS_MODEL;
  
                    }
  
                  }
  
                } else {
  
                  if ($modelCounts == 1) {
  
                    $relationClass = $includes[$index];
                    $relationString = $relationsListModelOriginal[$relationClass];
  
                  } else if ($index == 1) {
  
                    $relationClass = $includes[$index];
                    $relationString = $listaTemp[$relationClass];
  
                  }
  
                }
  
              }
  
              if ($relationString) {
  
                $retorno[$key] = $value.":".getCampos($relationString,true);
  
              }
  
            }
  
          }
  
          return $retorno;
        }
        return null;
      }
      
      private $removerDosParametros = ["include"];
      
      public function getParametros($request){

        $query = $request->query();
  
        foreach ($this->removerDosParametros as $key) {
  
          if (isset($query[$key])) {
            unset($query[$key]);
          }
  
        }
  
        return $query;
      }
      
    public function invalidOperation($identifier,$data = null){

      $objetoRetorno = (object) array(
        "identifier" => "backEnd.erro.identifierUndefined"
      );

      if (!$identifier) {
        $identifier = "backEnd.erro.identifierUndefined";
      }

      if (is_array($identifier)) {

        $objetoRetorno = (object) array(
          "errors" => $identifier,
          "data_report" => $data
        );

        s_log("Operações invalidas [".format_to_string($identifier)."] object: ".format_to_string($data));

      } else {

        $objetoRetorno = (object) array(
          "code" => $identifier,
          "data_report" => $data
        );

        $objetoRetorno = array(
          "errors" => [$objetoRetorno]
        );

        s_log("Operação invalida $identifier object: ".format_to_string($data));

      }

      $status = 500;

      if (isset($data["status"]) && is_numeric($data["status"])) {
        $status = $data["status"];
      }

      if (is_numeric($data)) {
        $status = $data;
      }

      return $this->getJsonResponse($objetoRetorno,array("status" => $status ));
    }
    
     /**
     * cria uma resposta JSON API pelo dado objeto passado.
     *
     * @param  Object $objeto
     * @return \Illuminate\Http\Response
     */
    public function getJsonResponse($objeto,$meta = null){

      $headers = ['Content-Type' => 'application/json'];

      $usuario = Auth::user();

      if ($usuario && $usuario->should_update()) {
        $headers['Session-Update'] = true;
        $headers['Access-Control-Expose-Headers'] = "Session-Update";

          // verifica parametro de atualização para que n se repita a request
          // se existe deve desativar a atualização, pois o dado sistema foi atualizado
        $usuario->atualizarCacheSessao();
          $usuario->change_should_update(false); // ta uma merda com isso;
        }

        if (!is_string($objeto)) {
          $objeto = format_to_string($objeto);
        }

        $status = 200;

        if (isset($meta["status"]) && is_numeric($meta["status"])) {
          $status = $meta["status"];
        }

        return $this->response
        ->withHeaders($headers)
        ->setStatusCode($status)
        ->setContent($objeto);
      }
      
    public function delSimbol($string)
    {
        return preg_replace('/[^\p{L}\p{N}\s]/u', '', $string);
    }

    public function cedente_sdg($psf,$ps){
      $p = strpos($ps,'-')-1;

      if ($p=-1){
         $p=strlen($ps);
      }

      $s = substr($ps,0,$p);
      return $this->addzeros($psf,$s);
    }
  
  public function padleft($value, $string, $size)
  {
      return str_pad($value, $size, $string, STR_PAD_LEFT);
  }
  
  public function calculaDigitoVerificador($valor){
    $valores = str_split($valor);
    $multiplicado = false;
    $somaFinal = 0;
    foreach ($valores as $value) {
      if ($multiplicado) {
        $somaFinal += number_format($value);
      }else{
        $valorMulti = (number_format($value) * 2);
        if($valorMulti >= 10){
          $valoresEx =  str_split($valorMulti);
          foreach ($valoresEx as $valorEx) {
            $somaFinal += number_format($valorEx);
          }
        }else{
          $somaFinal += $valorMulti;
        }
      }

      $multiplicado = !$multiplicado;
    }

    if (count(explode('.',($somaFinal / 10))) > 1) {
      return (10 - number_format(explode('.',($somaFinal / 10))[1])) ;
    }else{
      return 0;
    }
  }

  public function dv11_bb($pdv10)
  {
      $pdv10=trim($pdv10);
      $x = 0;
      $h = 9;
      $k=strlen($pdv10) - 1;
      while ($k >= 0) {
          $g = intval(substr($pdv10, $k, 1)) * $h;
          $x = $x + $g;
          $k--;
          $h --;
          if ($h < 2 ) {
              $h = 9;
          }
      }

      $h=($x % 11);
      if ($h == 10) {
          $h = "X";
      } else {
          $h = (string) $h;
      }

      return ($h);
  }

  public function monta_ld_cb($cod_bar, $valor, $f_vcto)
  {
      $campo1 = substr($cod_bar, 0, 4).substr($cod_bar, 19, 5);
      $campo2 = substr($cod_bar, 24, 10);
      $campo3 = substr($cod_bar, 34, 10);
      $campo4 = $f_vcto.str_replace(".", "", strrev(substr(strrev($valor),0,11)));
      $dvcampo1 = $this->dv10(" ".$campo1);
      $dvcampo2 = $this->dv10($campo2);
      $dvcampo3 = $this->dv10($campo3);
      $lin_dig = substr($campo1, 0, 5).".".substr($campo1, 5, 4).$dvcampo1."  ".
      substr($campo2, 0, 5).".".substr($campo2, 5, 5).$dvcampo2."  ".
      substr($campo3, 0, 5).".".substr($campo3, 5, 5).$dvcampo3."  ".$campo4;
      $lin_dig = substr($lin_dig, 0, 41).$this->dv_cod_bar($cod_bar).substr($lin_dig, 39, 16);
      return $lin_dig;
  }

  public function dv10($pdv10)
  {
      $a[0] = intval(substr($pdv10, 0, 1)) * 1;
      $a[1] = intval(substr($pdv10, 1, 1)) * 2;
      $a[2] = intval(substr($pdv10, 2, 1)) * 1;
      $a[3] = intval(substr($pdv10, 3, 1)) * 2;
      $a[4] = intval(substr($pdv10, 4, 1)) * 1;
      $a[5] = intval(substr($pdv10, 5, 1)) * 2;
      $a[6] = intval(substr($pdv10, 6, 1)) * 1;
      $a[7] = intval(substr($pdv10, 7, 1)) * 2;
      $a[8] = intval(substr($pdv10, 8, 1)) * 1;
      $a[9] = intval(substr($pdv10, 9, 1)) * 2;
      $soma = 0;
      for ($x=0;$x<10;$x++) {
          if ($a[$x] > 9) {
              $a[$x] = $a[$x] - 9;
          }
          $soma += $a[$x];
      }
      $ddv3 = intval($soma / 10);
      $ddv2 = $soma - ($ddv3 * 10);
      $ddv1 = 10 - $ddv2;
      if ($ddv1 == 10) {
          $ddv1 = 0;
      }
      return (string) $ddv1;
  }

  public function dv_cod_bar($cod_bar)
  {
      $j = substr($cod_bar, 0, 4).substr($cod_bar, 5, 39);
      $x = 0;
      $h = 2;
      $a = 42;
      while ($a >= 0) {
          $g = intval(substr($j, $a, 1)) * $h;
          $a--;
          if ($h >= 9) {
              $h = 1;
          }
          $h ++;
          $x += $g;
      }
      $h = ($x % 11);
      if (($h == 0) or ($h == 1) or ($h == 10)) {
          $dv = 1;
      } else {
          $dv = 11 - $h;
      }
      return (string) $dv;
  }

  public function fatorVenc($DataVenc)
  {

      $DataVenc = date("Y-m-d",strtotime($DataVenc));

      $DataVenc = explode('-',$DataVenc);
      $DiaVenc = $DataVenc[2];
      $MesVenc = $DataVenc[1];
      $AnoVenc = $DataVenc[0];

      $DataInic = explode('-','1997-10-07');
      $DiaInic = $DataInic[2];
      $MesInic = $DataInic[1];
      $AnoInic = $DataInic[0];

      $DataInic = mktime(0,0,0,$MesInic,$DiaInic,$AnoInic);
      $DataVenc = mktime(0,0,0,$MesVenc,$DiaVenc,$AnoVenc);

      $fatorVenc = $DataVenc - $DataInic; //Fator de vencto. em seg.
      $fatorVenc = round($fatorVenc/86400); //Fator de vencto. em dias

      return $fatorVenc;
  }

  public function CalcDV11($codigo) {
    $codigo = (string) ( (int) trim($codigo) );
    $x = 0;
    $h = 9;
    $k = null;
    $g = null;

    for ($k=slen($codigo) - 1; $k >= 0  ; $k-- ) {
        $g = (int) substr($codigo, $k,1) * $h;
        $x += $g;
        $h--;
        if ( $h < 2) {
            $h = 9;
        }
    }

    return $x % 11;
  }
    
  public function stringToDate($string,$formato) {
    if(strlen($string) == 6){
      $day = substr($string, 0 , -4);
      $month = substr($string, 2 , -2);
      $year = substr($string, 4);
      $year = '20' . $year;
      $format = $year . "/" . $month . "/" . $day;
      $time_input = strtotime($format);
      return date($formato, $time_input);
      // $date_input = getDate($time_input); 
      // print_r($date_input);
      // print_r($year);
      // $year = ;

      // $string
    }
    // return str_pad("", $length, " ");
  }

  public function digitoBarras($valor) {
    $valores = str_split($valor);
    $multiplicado = 4;
    $soma = 0;
    foreach ($valores as $value) {
      $soma += ($value * $multiplicado);
      if ($multiplicado == 2) {
        $multiplicado = 9; 
      }else{
        $multiplicado -= 1; 
      }
    }
    
    if (fmod(($soma / 11), 1) !== 0.00) {
      $valorEx = explode(".", ($soma / 11));
      $resto = $soma - ($valorEx[0] * 11); 
      
      if ($resto == 0 || $resto == 1) {
        return 1;
      }else{
        return 11 - $resto;
      }
    }else{
      return 1;
    }
  }

  public function brancos($length) {
    return str_pad("", $length, " ");
  }
  
  function addzeros($qtd,$val)
  {
      if (!is_float($val)) {
          $val = intval($val);
      }
      $val = str_replace(".", "", number_format($val,0,'.',''));
      while (strlen($val) < $qtd)
          $val = '0'.$val;
      return $val;
  }
}
