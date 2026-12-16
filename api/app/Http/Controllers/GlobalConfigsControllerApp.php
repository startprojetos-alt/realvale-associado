<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;

use App\GlobalConfigs;
use App\Account;

class GlobalConfigsControllerApp extends Controller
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
    public function visualizar(Request $request){
      try {
        $includeSimple = $this->getInclude($request);
        $include = $this->getInclude($request,GlobalConfigs::class);
        $parametros = $this->getParametros($request);
        $userRquest = $request->user();

        if (!$userRquest->pegaPermissoes()['is_administrador']) {
          throw new Exception("backEnd.erro.user.notPermission");
        }

        $user = $request->user();
        $globalConfig = GlobalConfigs::first();
        
        if ($include) {
          $globalConfig->load($include);
        }

          return $this->getJsonApiResponse($globalConfig,$this->getInclude($request));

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
        $include = $this->getInclude($request,GlobalConfigs::class);
        $userRquest = $request->user();
        $dadosLog = [];
        $logRelacionamentos = [];
        // $userDB = $relacionamentos["user"]['data'];
        
        if (!$userRquest->pegaPermissoes()['is_administrador']) {
          throw new Exception("backEnd.erro.user.notPermission");
        }
        
        $globalConfig = GlobalConfigs::first();

        $globalConfig->titulo_empresa = $attributes['titulo_empresa'];
        $globalConfig->token = $attributes['token'];
        $globalConfig->cnpj = $attributes['cnpj'];
        $globalConfig->membership_value = $attributes['membership_value'];

        if(!$globalConfig->save()){
          return $this->invalidOperation("backEnd.erro.globalConfig.salvar");
        }

        $account = Account::find($globalConfig->account_id);

        $account->type = $relacionamentos['account']['data']['attributes']['type']; 
        $account->convention = $relacionamentos['account']['data']['attributes']['convention']; 
        $account->beneficiary_code = $relacionamentos['account']['data']['attributes']['beneficiary_code']; 
        $account->agency = $relacionamentos['account']['data']['attributes']['agency']; 
        $account->code_agency = $relacionamentos['account']['data']['attributes']['code_agency']; 
        $account->account = $relacionamentos['account']['data']['attributes']['account']; 
        $account->account_code = $relacionamentos['account']['data']['attributes']['account_code']; 
        $account->wallet = $relacionamentos['account']['data']['attributes']['wallet']; 
        $account->pix = $relacionamentos['account']['data']['attributes']['pix']; 
        
        $account->bank_id = $relacionamentos['account']['data']["relationships"]['bank']['data']['id']; 
        // $docGroupsConections = $document->docGroups->pluck('id')->toArray();
        // $docGroupsConectionsNovos = array_column($relacionamentos["docGroups"]['data'], 'id');
        // $docGroupsConectionsExcluidos = array_diff($docGroupsConections, $docGroupsConectionsNovos);
        // $docGroupsConectionsExcluidosQuery = DocumentGroup::whereIn('id',$docGroupsConectionsExcluidos);
        // $docGroupsConectionsExclui = $docGroupsConectionsExcluidosQuery->get();
          
        // foreach ($docGroupsConectionsExclui as $docGroupsConectionsExcluido) {
        //   $docGroupsConectionsExcluido->delete();
        // }
        
        // if(isset($relacionamentos["docGroups"]['data'])) {
        //   foreach ($relacionamentos["docGroups"]['data'] as $docGroupsDB) {            
        //     $DocumentGroup = new DocumentGroup();
            
        //     if($docGroupsDB["id"]){
        //       $DocumentGroup = DocumentGroup::find($docGroupsDB["id"]);
        //     }else{
        //       $DocumentGroup->document_id = $document->id;
        //       $DocumentGroup->group_id = $docGroupsDB["relationships"]["group"]["data"]['id'];
        //     }

        //     $DocumentGroup->order = $docGroupsDB["attributes"]['order'];

        //     if(!$DocumentGroup->save()){
        //       return $this->invalidOperation("backEnd.erro.DocumentGroup.salvar");
        //     }
        //   }
        // }
        // $linesConections = $document->lines->pluck('id')->toArray();
        // $linesNovos = array_column($relacionamentos["lines"]['data'], 'id');
        // $linesExcluidos = array_diff($linesConections, $linesNovos);
        // $linesExcluidosQuery = Line::whereIn('id',$linesExcluidos);
        // $linesExclui = $linesExcluidosQuery->get();

        // foreach ($linesExclui as $lineExclui) {
        //   $lineExclui->delete();
        // }

        // if(isset($relacionamentos["lines"]['data'])) {
        //   foreach ($relacionamentos["lines"]['data'] as $lineDB) {            
        //     $line = new Line();
            
        //     if($lineDB["id"]){
        //       $line = Line::find($lineDB["id"]);
        //     }else{
        //       $line->document_id = $document->id;
        //     }

        //     $line->type = $lineDB["attributes"]['type'];
        //     $line->font = $lineDB["attributes"]['font'];
        //     $line->color = $lineDB["attributes"]['color'];
        //     $line->direction = $lineDB["attributes"]['direction'];
        //     $line->text = $lineDB["attributes"]['text'];
        //     $line->title = $lineDB["attributes"]['title'];
        //     $line->size = $lineDB["attributes"]['size'];
        //     $line->borderTop = $lineDB["attributes"]['borderTop'];
        //     $line->borderRight = $lineDB["attributes"]['borderRight'];
        //     $line->borderBottom = $lineDB["attributes"]['borderBottom'];
        //     $line->borderLeft = $lineDB["attributes"]['borderLeft'];

        //     if(!$line->save()){
        //       return $this->invalidOperation("backEnd.erro.line.salvar");
        //     }
        //   }
        // }

        $resultado = GlobalConfigs::findOrFail( (int) $globalConfig->id);

        if ($include) {
            $resultado->load($include);
        }

        return $this->getJsonApiResponse($resultado,$this->getInclude($request));
      } catch (Exception $e) {
        return $this->errorHandle($e,mensagemFinal("cadastrarNota"));
      }
    }

  
}
