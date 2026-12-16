<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;

use App\Vehicle;
use App\Document;
use App\Group;
use App\Line;
use App\PriceTable;
use App\DocumentGroup;
use App\Table;
use DB;
use Dompdf\Dompdf;
use Dompdf\Options;

class DocumentsControllerApp extends Controller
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
    public function visualizar(Request $request, $id){
      try {
        $includeSimple = $this->getInclude($request);
        $include = $this->getInclude($request,Document::class);
        $parametros = $this->getParametros($request);

        $user = $request->user();
        $document = Document::findOrFail( (int) $id);
        
        if ($include) {
          $document->load($include);
        }

          return $this->getJsonApiResponse($document,$this->getInclude($request));

      } catch (Exception $e) {
        return $this->errorHandle($e, mensagemFinal("proprioUsuario"));
      }
    }

    public function geraDocumento(Request $request){
      try {
        $dados = $request->get('dados');
        $user = $request->user();
            
        if (!($user->pegaPermissoes()['is_administrador'] || $user->pegaPermissoes()['is_funcionario'])) {
          throw new Exception("backEnd.erro.user.notPermission");
        }
        $document = Document::find($dados['documento']);
        $valores = [];
        
        if(isset($parametros['associado'])){
          $valores['user_id'] = $parametros['associado'];
        }
        if(isset($parametros['evento'])){
          $valores['event_id'] = $parametros['evento'];
        }
        if(isset($parametros['veiculo'])){
          $valores['vehicle_id'] = $parametros['veiculo'];
        };

        $htmlLinha = '';

        if ($dados) {
          $document->load(['docGroups','docGroups.group','docGroups.group.lines','lines']);
          $options = new Options();
          $options->set('isRemoteEnabled', true);
          $options->set('enable_remote', true);
          $options->set("DOMPDF_ENABLE_REMOTE", false);
          $dompdf = new Dompdf($options);

          $htmlLinha = $this->geraHtmlPdf($document,$valores);
          
          $dompdf->loadHtml($htmlLinha);
          $dompdf->setPaper('A4');
          // $dompdf->render();
          $dompdf->stream();

        }

        return $htmlLinha;
      } catch (Exception $e) {
        return $this->errorHandle($e, mensagemFinal("listarLeitura"));
      }
    }

    public function pegaDocumento(Request $request){
      try {

        // -*- visualizar os dados iniciais para a logica
        // $include = $this->getInclude($request,Design::class); // busca o parametro include da requisição
        $parametros = $this->getParametros($request); // busca todos os outros parametros da requisição
        // $user = $request->user(); // busca os dados do usuario logado
        // -*- variaveis de controle
        // $unica = false;
        // -*- inicia a consulta

        $valores = [];
        $documentQuery = Document::selectRaw(getCampos(Document::class,true));
        if(isset($parametros['vehicle'])){
          $valores['vehicle_id'] = $parametros['vehicle'];
          // $vehicle = Vehicle::find($parametros['vehicle'])->load(['design','automaker','plan','planProducts','planProducts.product','user','user.address','user.address.state','user.address.city']);
        };
        if(isset($parametros['user'])){
          $valores['user_id'] = $parametros['user'];
          // $vehicle = Vehicle::find($parametros['vehicle'])->load(['design','automaker','plan','planProducts','planProducts.product','user','user.address','user.address.state','user.address.city']);
        };
        if(isset($parametros['event'])){
          $valores['event_id'] = $parametros['event'];
          // $vehicle = Vehicle::find($parametros['vehicle'])->load(['design','automaker','plan','planProducts','planProducts.product','user','user.address','user.address.state','user.address.city']);
        };
        if (isset($parametros['type'])) {
          $documentQuery->where('type',$parametros['type']);
        }
        if (isset($parametros['document'])) {
          $documentQuery->where('id',$parametros['document']);
        }

        $document = $documentQuery->first();

        $htmlLinha = '';

        if (isset($document)) {
          $document->load(['docGroups','docGroups.group','docGroups.group.lines','lines']);
          $options = new Options();
          $options->set('isRemoteEnabled', true);
          $options->set('enable_remote', true);
          $options->set("DOMPDF_ENABLE_REMOTE", false);
          $dompdf = new Dompdf($options);
          
          $htmlLinha = $this->geraHtmlPdf($document,$valores);
          
          $dompdf->loadHtml($htmlLinha);
          $dompdf->setPaper('A4');
          $dompdf->render();
          // $dompdf->stream();
        }

        return $htmlLinha;

      } catch (Exception $e) {
        return $this->errorHandle($e, mensagemFinal("listarDesign"));
      }

    }

    public function listar(Request $request){
      try {

        // -*- visualizar os dados iniciais para a logica
        $include = $this->getInclude($request,Document::class); // busca o parametro include da requisição
        $parametros = $this->getParametros($request); // busca todos os outros parametros da requisição
        // $user = $request->user(); // busca os dados do usuario logado
        // -*- variaveis de controle
        // $unica = false;
        // -*- inicia a consulta
        $query = Document::selectRaw(getCampos(Document::class,true));

        if (isset($parametros['type'])) {
          $query->where('type',$parametros['type']);
        }

        if (isset($parametros['paginacao'])) {
          $meta = $this->criaPaginacao($query, $parametros, Document::class);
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

    public function listaGrupos(Request $request){
      try {

        // -*- visualizar os dados iniciais para a logica
        $include = $this->getInclude($request,Group::class); // busca o parametro include da requisição
        $parametros = $this->getParametros($request); // busca todos os outros parametros da requisição
        // $user = $request->user(); // busca os dados do usuario logado
        // -*- variaveis de controle
        // $unica = false;
        // -*- inicia a consulta
        $query = Group::selectRaw(getCampos(Group::class,true));

        if (isset($parametros['paginacao'])) {
          $meta = $this->criaPaginacao($query, $parametros, Group::class);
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
    // docGroups CdocGroups.group CdocGroups.group.lines Clines
    public function cadastrar(Request $request){
      try {
          $jsonApiRequest = new JsonApiRequestService($request);
          $attributes = $jsonApiRequest->getAttributes();
          $relacionamentos = $jsonApiRequest->getRelationships();
          $parametros = $this->getParametros($request);
          $include = $this->getInclude($request,Document::class);
          $userRquest = $request->user();
          $dadosLog = [];
          $logRelacionamentos = [];
          $document = new Document();
          $document->name = $attributes['name'];
          $document->description = $attributes['description'];
          $document->status = $attributes['status'];
          $document->type = $attributes['type'];

          if(!$document->save()){
            return $this->invalidOperation("backEnd.erro.group.salvar");
          }
          if(isset($relacionamentos["docGroups"]['data'])) {
            foreach ($relacionamentos["docGroups"]['data'] as $docGroupsDB) {
              $DocumentGroup = new DocumentGroup();

              $DocumentGroup->order = $docGroupsDB["attributes"]['order'];
              $DocumentGroup->document_id = $document->id;
              $DocumentGroup->group_id = $docGroupsDB["relationships"]["group"]["data"]['id'];

              if(!$DocumentGroup->save()){
                return $this->invalidOperation("backEnd.erro.DocumentGroup.salvar");
              }
            }
          }

          if(isset($relacionamentos["lines"]['data'])) {
            foreach ($relacionamentos["lines"]['data'] as $lineDB) {
              $line = new Line();
              $line->type = $lineDB["attributes"]['type'];
              $line->font = $lineDB["attributes"]['font'];
              $line->color = $lineDB["attributes"]['color'];
              $line->direction = $lineDB["attributes"]['direction'];
              $line->text = $lineDB["attributes"]['text'];
              $line->title = $lineDB["attributes"]['title'];
              $line->size = $lineDB["attributes"]['size'];
              $line->borderTop = $lineDB["attributes"]['borderTop'];
              $line->borderRight = $lineDB["attributes"]['borderRight'];
              $line->borderBottom = $lineDB["attributes"]['borderBottom'];
              $line->borderLeft = $lineDB["attributes"]['borderLeft'];
              $line->document_id = $document->id;

              if(!$line->save()){
                return $this->invalidOperation("backEnd.erro.line.salvar");
              }
            }
          }

          $resultado = Document::findOrFail( (int) $document->id);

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
        $include = $this->getInclude($request,Document::class);
        $userRquest = $request->user();
        $dadosLog = [];
        $logRelacionamentos = [];
        // $userDB = $relacionamentos["user"]['data'];
        
        if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'])) {
          throw new Exception("backEnd.erro.user.notPermission");
        }
        $document = Document::find($id)->load(['docGroups','lines']);

        $document->name = $attributes['name'];
        $document->description = $attributes['description'];
        $document->status = $attributes['status'];
        $document->type = $attributes['type'];

        if(!$document->save()){
          return $this->invalidOperation("backEnd.erro.group.salvar");
        }

        $docGroupsConections = $document->docGroups->pluck('id')->toArray();
        $docGroupsConectionsNovos = array_column($relacionamentos["docGroups"]['data'], 'id');
        $docGroupsConectionsExcluidos = array_diff($docGroupsConections, $docGroupsConectionsNovos);
        $docGroupsConectionsExcluidosQuery = DocumentGroup::whereIn('id',$docGroupsConectionsExcluidos);
        $docGroupsConectionsExclui = $docGroupsConectionsExcluidosQuery->get();
          
        foreach ($docGroupsConectionsExclui as $docGroupsConectionsExcluido) {
          $docGroupsConectionsExcluido->delete();
        }
        
        if(isset($relacionamentos["docGroups"]['data'])) {
          foreach ($relacionamentos["docGroups"]['data'] as $docGroupsDB) {            
            $DocumentGroup = new DocumentGroup();
            
            if($docGroupsDB["id"]){
              $DocumentGroup = DocumentGroup::find($docGroupsDB["id"]);
            }else{
              $DocumentGroup->document_id = $document->id;
              $DocumentGroup->group_id = $docGroupsDB["relationships"]["group"]["data"]['id'];
            }

            $DocumentGroup->order = $docGroupsDB["attributes"]['order'];

            if(!$DocumentGroup->save()){
              return $this->invalidOperation("backEnd.erro.DocumentGroup.salvar");
            }
          }
        }
        $linesConections = $document->lines->pluck('id')->toArray();
        $linesNovos = array_column($relacionamentos["lines"]['data'], 'id');
        $linesExcluidos = array_diff($linesConections, $linesNovos);
        $linesExcluidosQuery = Line::whereIn('id',$linesExcluidos);
        $linesExclui = $linesExcluidosQuery->get();

        foreach ($linesExclui as $lineExclui) {
          $lineExclui->delete();
        }

        if(isset($relacionamentos["lines"]['data'])) {
          foreach ($relacionamentos["lines"]['data'] as $lineDB) {            
            $line = new Line();
            
            if($lineDB["id"]){
              $line = Line::find($lineDB["id"]);
            }else{
              $line->document_id = $document->id;
            }

            $line->type = $lineDB["attributes"]['type'];
            $line->font = $lineDB["attributes"]['font'];
            $line->color = $lineDB["attributes"]['color'];
            $line->direction = $lineDB["attributes"]['direction'];
            $line->text = $lineDB["attributes"]['text'];
            $line->title = $lineDB["attributes"]['title'];
            $line->size = $lineDB["attributes"]['size'];
            $line->borderTop = $lineDB["attributes"]['borderTop'];
            $line->borderRight = $lineDB["attributes"]['borderRight'];
            $line->borderBottom = $lineDB["attributes"]['borderBottom'];
            $line->borderLeft = $lineDB["attributes"]['borderLeft'];

            if(!$line->save()){
              return $this->invalidOperation("backEnd.erro.line.salvar");
            }
          }
        }

        $resultado = Document::findOrFail( (int) $document->id);

        if ($include) {
            $resultado->load($include);
        }

        return $this->getJsonApiResponse($resultado,$this->getInclude($request));
      } catch (Exception $e) {
        return $this->errorHandle($e,mensagemFinal("cadastrarNota"));
      }
    }

    public function cadastrarGrupos(Request $request){
      try {
          $jsonApiRequest = new JsonApiRequestService($request);
          $attributes = $jsonApiRequest->getAttributes();
          $relacionamentos = $jsonApiRequest->getRelationships();
          $parametros = $this->getParametros($request);
          $include = $this->getInclude($request,Group::class);
          $userRquest = $request->user();
          $dadosLog = [];
          $logRelacionamentos = [];
          // $userDB = $relacionamentos["user"]['data'];

          $group = new Group();
          $group->name = $attributes['name'];

          if(!$group->save()){
            return $this->invalidOperation("backEnd.erro.group.salvar");
          }

          if($relacionamentos["lines"]['data']) {
            foreach ($relacionamentos["lines"]['data'] as $lineDB) {
              $line = new Line();
              $line->order = $lineDB["attributes"]['order'];
              $line->type = $lineDB["attributes"]['type'];
              $line->font = $lineDB["attributes"]['font'];
              $line->color = $lineDB["attributes"]['color'];
              $line->direction = $lineDB["attributes"]['direction'];
              $line->text = $lineDB["attributes"]['text'];
              $line->title = $lineDB["attributes"]['title'];
              $line->size = $lineDB["attributes"]['size'];
              $line->borderTop = $lineDB["attributes"]['borderTop'];
              $line->borderRight = $lineDB["attributes"]['borderRight'];
              $line->borderBottom = $lineDB["attributes"]['borderBottom'];
              $line->borderLeft = $lineDB["attributes"]['borderLeft'];
              $line->group_id = $group->id;

              if(!$line->save()){
                return $this->invalidOperation("backEnd.erro.line.salvar");
              }
            }
          }

          $resultado = Group::findOrFail( (int) $group->id);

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
          $include = $this->getInclude($request,Document::class);
          $userRequest = $request->user();

          if (!($userRequest->pegaPermissoes()['is_administrador'] || $userRequest->pegaPermissoes()['is_funcionario'])) {
              throw new Exception("backEnd.erro.user.notPermission");
          }

          $document = Document::find($id)->load(['docGroups','lines']);

          foreach ($document->docGroups as $docGroup) {
            if (!$docGroup->delete()) {
                return $this->invalidOperation("backEnd.erro.docGroup.delete");
            }            
          }
          
          foreach ($document->lines as $line) {
            if (!$line->delete()) {
                return $this->invalidOperation("backEnd.erro.line.delete");
            }
          }

          if (!$document->delete()) {
              return $this->invalidOperation("backEnd.erro.document.delete");
          }
          
          return $this->getJsonApiResponse([]);
      } catch (Exception $e) {
        return $this->errorHandle($e,mensagemFinal("excluirAnexo"));
      }
    }



    

      // public function getBaseDoc(Request $request){
      //   try {
  
      //     // -*- visualizar os dados iniciais para a logica
      //     // $include = $this->getInclude($request,Design::class); // busca o parametro include da requisição
      //     $parametros = $this->getParametros($request); // busca todos os outros parametros da requisição
      //     // $user = $request->user(); // busca os dados do usuario logado
      //     // -*- variaveis de controle
      //     // $unica = false;
      //     // -*- inicia a consulta


      //     if(isset($parametros['vehicle'])){
      //       $vehicle = Vehicle::find($parametros['vehicle'])->load(['design','automaker','plan','planProducts','planProducts.product','user','user.address','user.address.state','user.address.city']);
      //     };
      //     $document = Document::where('type',$parametros['type'])->first()->load(['lines']);
      //     // print_r($vehicle->planProducts);
      //     $options = new Options();
      //     $options->set('isRemoteEnabled', true);
      //     $options->set('enable_remote', true);
      //     $options->set("DOMPDF_ENABLE_REMOTE", false);
      //     $dompdf = new Dompdf($options);
      //     // $pesquisa = (float) str_replace(",", ".", $pesquisa);
      //     // "{products.valor}",
      //     // "{products.product}",

      //     $valorTotal = 0;
      //     $htmlLinha = '<div style="padding: 0 30px;font-size: 0.8rem;">';
      //     $isFlex = false;
      //     $somaWidth = 0;
      //     $ignora = false; 
      //     foreach ($document->lines as $index => $line) {
      //       if ($ignora) {
      //         $ignora = false;
      //       }else{
      //         if($line->text == '{products.product}'){
      //           if($document->lines[$index + 1]->text == '{products.valor}'){
      //             $ignora = true;


      //             $PricesRegionals = DB::table('price_table_regional')->where("regional_id",$vehicle->regional_id)->get('price_table_id')->pluck('price_table_id')->all();
      //             $priceTableDesigns = DB::table('price_table_designs')->where("design_id",$vehicle->design_id)->get('price_table_id')->pluck('price_table_id')->all();
      //             $priceTableId = array_not_unique(array_merge($PricesRegionals, $priceTableDesigns));
      //             $priceTable = PriceTable::whereIn("id",$priceTableId)->where('driver',(($vehicle->mode_use == "empresa") ? true : false))->get('id')->pluck('id')->all();

      //             $table = Table::selectRaw(getCampos(Table::class,true))->where("start_range", "<=", $vehicle->value_fipe)->where("end_range",">=",$vehicle->value_fipe)->whereIn("price_table_id",$priceTable)->first();

      //             $valorBase = $table->value_monthly + $vehicle->plan->additional_value;
                  
      //             if ($table->type_monthly == 'porcentagem') {
      //               $valorBase = number_format(( ($vehicle->value_fipe / 100) * $table->value_monthly ), 2, '.', "") + $vehicle->plan->additional_value;
      //             }

      //             foreach ($vehicle->planProducts as $planProduct) {
      //               $valor = $planProduct->value; 
      //               if($planProduct->format != 'fixo'){
      //                 $valor = ($planProduct->value * $valorBase) / 100;
      //               }
      //               $valorTotal = $valorTotal + $valor;
      //               $htmlLinha = $htmlLinha . '<div style="display: flex;border-bottom: solid 1px #f0efef;border-top: solid 1px #f0efef;">
      //                 <div style=" width: '. $line->size  .'%;">
      //                 ' . $planProduct->product->name . '
      //                 </div>
      //                 <div style=" width: '. $document->lines[$index + 1]->size  .'%;">
      //                   ' . format_money($valor) . '
      //                 </div>
      //               </div>';
                    
                    
      //             }

      //           }
                
                

      //         }else{
      //             if($line->group_id && !$isFlex){
      //               $isFlex = true;
      //               $htmlLinha = $htmlLinha . '<div style="display: flex;align-items: end;">'; 
      //             }
      //             if ($line->group_id && $line->size) {
      //               $somaWidth = $somaWidth + $line->size;
      //             }
      //             switch ($line->type) {
      //               case 'text':
      //                 $htmlLinha = $htmlLinha . '<div style="'; 
      //               break;
      //               case 'space':
      //                 $htmlLinha = $htmlLinha . '<div style="min-height: 1rem;'; 
      //               break;
      //               case 'logo':
      //                 // $htmlLinha = $htmlLinha . '<img url="' . $line->url . '" style="'; 
      //                 $htmlLinha = $htmlLinha . '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 373.96 106.74" style="width: 15%;">
      //                   <defs>
      //                     <style>
      //                       .cls-1 {
      //                         fill: #f26726;
      //                       }
      
      //                       .cls-1, .cls-2, .cls-3 {
      //                         fill-rule: evenodd;
      //                       }
      
      //                       .cls-2 {
      //                         fill: #1b1056;
      //                       }
      
      //                       .cls-3 {
      //                         fill: #939598;
      //                       }
      //                     </style>
      //                   </defs>
      //                   <g id="Camada_2" data-name="Camada 2">
      //                     <g id="Camada_1-2" data-name="Camada 1">
      //                       <g>
      //                         <path class="cls-1" d="M365.28,84.68H374V76.56a1.25,1.25,0,0,0-1.24-1.24h-7.44Z"/>
      //                         <path class="cls-2" d="M17.14,47.13h17.7L52,83.33a2.58,2.58,0,0,0,2,1.35h9.81l-18-38.11C54,44.43,61.12,39,61.12,29.09V18.15C61.12,6.65,52.55,0,42,0H6.54A6.54,6.54,0,0,0,0,6.54V84.6H9.13a1.49,1.49,0,0,0,1.47-1.46V54.93c0-9.07-1.33-7.8,6.54-7.8Zm-4.4-9.69a2.14,2.14,0,0,1-2.14-2.15V11.84A2.14,2.14,0,0,1,12.74,9.7H42a8.57,8.57,0,0,1,8.57,8.57v10.6A8.57,8.57,0,0,1,42,37.44ZM81.87,84.68h30.32V76.56a1.26,1.26,0,0,0-1.25-1.24H81.87a6.64,6.64,0,0,1-6.65-6.65c-.19-9-1.19-7.89,4.4-7.89h30.89c2.71,0,2.93-1.58,2.93-3.5v-13c0-10.54-7.33-16.07-16.46-16.07H81.87c-9.13,0-16.46,5.53-16.46,16.07v24A16.41,16.41,0,0,0,81.87,84.68ZM97.32,37.44c4.4,0,6.54,2.16,6.54,6.71v6.14a1.25,1.25,0,0,1-1.24,1.24H76.35a1.22,1.22,0,0,1-1.13-1.24V44.15c0-4.55,2.93-6.71,6.65-6.71Zm50.3-9.25H123.94v8a1.25,1.25,0,0,0,1.24,1.24h22.44a6.39,6.39,0,0,1,6.76,6.72V47a1.25,1.25,0,0,1-1.24,1.24h-19a16.41,16.41,0,0,0-16.47,16.46v3.5a16.41,16.41,0,0,0,16.47,16.46h26.38a3.56,3.56,0,0,0,3.61-3.61v-37c0-10.33-7.33-15.86-16.46-15.86ZM127.43,68.45V64.27a6.6,6.6,0,0,1,6.66-6.65h17.36c3.18-.29,2.93,1.66,2.93,5.36V73.86a1.16,1.16,0,0,1-1.12,1.24H134.09a6.6,6.6,0,0,1-6.66-6.65ZM180.08,0h-9.45V83.44a1.25,1.25,0,0,0,1.24,1.24h9.45V1.24A1.25,1.25,0,0,0,180.08,0Zm75.66,68.45V64.27a6.59,6.59,0,0,1,6.66-6.65h17.36c3.17-.29,2.93,1.66,2.93,5.36V73.86a1.16,1.16,0,0,1-1.12,1.24H262.4a6.59,6.59,0,0,1-6.66-6.65Zm20.19-40.26H252.25v8a1.25,1.25,0,0,0,1.24,1.24h22.44a6.39,6.39,0,0,1,6.76,6.72V47a1.25,1.25,0,0,1-1.24,1.24H262.4a16.41,16.41,0,0,0-16.47,16.46v3.5A16.41,16.41,0,0,0,262.4,84.68h26.38a3.56,3.56,0,0,0,3.61-3.61v-37c0-10.33-7.33-15.86-16.46-15.86ZM307.56,0h-9.44V83.44a1.25,1.25,0,0,0,1.24,1.24h9.44V1.24A1.25,1.25,0,0,0,307.56,0ZM221.17,70.36l14-40.41c.7-2,.64-1.67,2.83-1.67h8.84L227.48,83.22a2.16,2.16,0,0,1-1.91,1.46h-8.91a2.19,2.19,0,0,1-1.92-1.46L185.43,0h9.81a2.26,2.26,0,0,1,1.91,1.35l24,69ZM331,84.68h31.62V75.32H331a6.64,6.64,0,0,1-6.65-6.65c-.19-9-1.19-7.89,4.4-7.89h30.89c2.71,0,2.93-1.58,2.93-3.5v-13c0-10.54-7.33-16.07-16.46-16.07H331c-9.13,0-16.46,5.53-16.46,16.07v24A16.41,16.41,0,0,0,331,84.68ZM346.4,37.44c4.4,0,6.54,2.16,6.54,6.71v6.14a1.25,1.25,0,0,1-1.24,1.24H325.43a1.22,1.22,0,0,1-1.13-1.24V44.15c0-4.55,2.93-6.71,6.65-6.71Z"/>
      //                       </g>
      //                       <g>
      //                         <path class="cls-3" d="M5.28,94.84H1.68v8.84H3v-3.35H5.28A2.67,2.67,0,0,0,8.09,97.6a2.7,2.7,0,0,0-2.81-2.76ZM5.1,99.15H3V96H5.1a1.51,1.51,0,0,1,1.66,1.58A1.48,1.48,0,0,1,5.1,99.15Z"/>
      //                         <path class="cls-3" d="M16.41,103.68h1.48l-2.34-4a2.41,2.41,0,0,0,1.65-2.32,2.51,2.51,0,0,0-2.64-2.54H11.18v8.84h1.35V99.84h1.75l2.13,3.84ZM12.53,96h1.92a1.31,1.31,0,0,1,1.42,1.35,1.27,1.27,0,0,1-1.42,1.3H12.53Z"/>
      //                         <path class="cls-3" d="M24.56,103.8A4.54,4.54,0,1,0,20,99.26a4.52,4.52,0,0,0,4.6,4.54Zm0-1.3a3.25,3.25,0,1,1,3.24-3.24A3.22,3.22,0,0,1,24.56,102.5Z"/>
      //                         <polygon class="cls-3" points="37.06 94.83 31 94.83 31 96.06 33.36 96.06 33.36 103.68 34.72 103.68 34.72 96.06 37.06 96.06 37.06 94.83"/>
      //                         <polygon class="cls-3" points="45.08 96.06 45.08 94.83 40.01 94.83 40.01 103.68 45.08 103.68 45.08 102.45 41.37 102.45 41.37 99.88 44.62 99.88 44.62 98.65 41.37 98.65 41.37 96.06 45.08 96.06"/>
      //                         <path class="cls-3" d="M52,102.5A3.25,3.25,0,1,1,52,96a3.25,3.25,0,0,1,2.33,1l1-.92A4.73,4.73,0,0,0,52,94.72a4.53,4.53,0,0,0-.46,9l-.5,1,.53.33a.82.82,0,0,1,.46-.14.54.54,0,0,1,.6.56.57.57,0,0,1-.58.58.89.89,0,0,1-.72-.38l-.65.23a1.55,1.55,0,0,0,1.38.82,1.24,1.24,0,0,0,1.25-1.25,1.07,1.07,0,0,0-1.13-1.1,1.33,1.33,0,0,0-.28,0l.32-.63a4.77,4.77,0,0,0,3.07-1.35l-1-.93A3.25,3.25,0,0,1,52,102.5Z"/>
      //                         <path class="cls-3" d="M60.82,92.72a.56.56,0,0,1,.5.33,1.25,1.25,0,0,0,1.09.65c.8,0,1.24-.69,1.24-1.57H63c0,.55-.19.89-.55.89a.57.57,0,0,1-.52-.33,1.31,1.31,0,0,0-1.09-.64c-.77,0-1.24.66-1.24,1.57h.69c0-.51.2-.9.57-.9Zm3.62,11h1.41l-3.51-8.85H60.88l-3.5,8.85h1.41l.73-1.91h4.19l.73,1.91ZM60,100.57l1.64-4.29,1.64,4.29Z"/>
      //                         <path class="cls-3" d="M72.25,103.8a4.54,4.54,0,1,0-4.6-4.54,4.52,4.52,0,0,0,4.6,4.54Zm0-1.3a3.25,3.25,0,1,1,3.24-3.24A3.21,3.21,0,0,1,72.25,102.5Z"/>
      //                         <path class="cls-3" d="M87,94.84h-3.6v8.84h1.35v-3.35H87a2.67,2.67,0,0,0,2.81-2.73A2.7,2.7,0,0,0,87,94.84Zm-.17,4.31H84.79V96h2.08a1.51,1.51,0,0,1,1.65,1.58A1.48,1.48,0,0,1,86.87,99.15Z"/>
      //                         <path class="cls-3" d="M98.13,103.68h1.41L96,94.83H94.58l-3.51,8.85h1.41l.73-1.91H97.4l.73,1.91Zm-4.46-3.11,1.64-4.29L97,100.57Z"/>
      //                         <path class="cls-3" d="M107.67,103.68h1.48l-2.34-4a2.41,2.41,0,0,0,1.65-2.32,2.51,2.51,0,0,0-2.64-2.54h-3.39v8.84h1.36V99.84h1.74l2.14,3.84ZM103.79,96h1.92a1.31,1.31,0,0,1,1.42,1.35,1.27,1.27,0,0,1-1.42,1.3h-1.92Z"/>
      //                         <path class="cls-3" d="M118.24,103.68h1.41l-3.51-8.85h-1.45l-3.51,8.85h1.41l.73-1.91h4.19l.73,1.91Zm-4.46-3.11,1.64-4.29,1.64,4.29Z"/>
      //                         <path class="cls-3" d="M176.14,103.8a4.77,4.77,0,0,0,3.3-1.36l-1-.93a3.23,3.23,0,0,1-2.33,1,3.25,3.25,0,0,1,0-6.49,3.23,3.23,0,0,1,2.33,1l1-.92a4.77,4.77,0,0,0-3.3-1.36,4.54,4.54,0,1,0,0,9.08Z"/>
      //                         <path class="cls-3" d="M188.56,103.68H190l-3.51-8.85H185l-3.51,8.85h1.41l.73-1.91h4.19l.73,1.91Zm-4.46-3.11,1.64-4.29,1.64,4.29Z"/>
      //                         <path class="cls-3" d="M198.1,103.68h1.47l-2.33-4a2.41,2.41,0,0,0,1.65-2.32,2.51,2.51,0,0,0-2.64-2.54h-3.39v8.84h1.36V99.84H196l2.14,3.84ZM194.22,96h1.92a1.31,1.31,0,0,1,1.42,1.35,1.27,1.27,0,0,1-1.42,1.3h-1.92Z"/>
      //                         <path class="cls-3" d="M207.73,103.68h1.48l-2.34-4a2.41,2.41,0,0,0,1.65-2.32,2.51,2.51,0,0,0-2.64-2.54H202.5v8.84h1.35V99.84h1.75l2.13,3.84ZM203.85,96h1.92a1.31,1.31,0,0,1,1.42,1.35,1.27,1.27,0,0,1-1.42,1.3h-1.92Z"/>
      //                         <path class="cls-3" d="M215.88,103.8a4.54,4.54,0,1,0-4.6-4.54,4.52,4.52,0,0,0,4.6,4.54Zm0-1.3a3.25,3.25,0,1,1,3.24-3.24A3.22,3.22,0,0,1,215.88,102.5Z"/>
      //                         <polygon class="cls-3" points="232.13 96.06 232.13 94.83 227.06 94.83 227.06 103.68 232.13 103.68 232.13 102.45 228.42 102.45 228.42 99.88 231.67 99.88 231.67 98.65 228.42 98.65 228.42 96.06 232.13 96.06"/>
      //                         <path class="cls-3" d="M242.42,94.84h-3.6v8.84h1.35v-3.35h2.25a2.67,2.67,0,0,0,2.81-2.73,2.7,2.7,0,0,0-2.81-2.76Zm-.18,4.31h-2.07V96h2.07a1.51,1.51,0,0,1,1.66,1.58A1.48,1.48,0,0,1,242.24,99.15Z"/>
      //                         <path class="cls-3" d="M253.51,103.68h1.41l-3.51-8.85H250l-3.51,8.85h1.41l.73-1.91h4.19l.73,1.91Zm-4.46-3.11,1.64-4.29,1.64,4.29Z"/>
      //                         <path class="cls-3" d="M263.05,103.68h1.47l-2.33-4a2.41,2.41,0,0,0,1.65-2.32,2.51,2.51,0,0,0-2.64-2.54h-3.39v8.84h1.36V99.84h1.74l2.14,3.84ZM259.17,96h1.92a1.31,1.31,0,0,1,1.42,1.35,1.27,1.27,0,0,1-1.42,1.3h-1.92Z"/>
      //                         <path class="cls-3" d="M273.62,103.68H275l-3.51-8.85h-1.45l-3.51,8.85H268l.73-1.91h4.19l.73,1.91Zm-4.46-3.11,1.64-4.29,1.64,4.29Z"/>
      //                         <path class="cls-3" d="M285.3,103.8a4.54,4.54,0,1,0-4.6-4.54,4.52,4.52,0,0,0,4.6,4.54Zm0-1.3a3.25,3.25,0,1,1,3.24-3.24A3.22,3.22,0,0,1,285.3,102.5Z"/>
      //                         <path class="cls-3" d="M298.86,103.8a2.51,2.51,0,0,0,2.8-2.5c0-1.63-1.23-2.22-2.37-2.7s-1.88-.75-1.88-1.62a1.13,1.13,0,0,1,1.26-1.09,2.72,2.72,0,0,1,2,.94l.76-.94a3.82,3.82,0,0,0-2.73-1.17,2.38,2.38,0,0,0-2.6,2.39c0,1.53,1.19,2.07,2.38,2.58,1,.42,1.86.78,1.86,1.68s-.64,1.25-1.5,1.25a3,3,0,0,1-2.27-1.2l-.86,1A4.34,4.34,0,0,0,298.86,103.8Z"/>
      //                         <polygon class="cls-3" points="309.89 96.06 309.89 94.83 304.82 94.83 304.82 103.68 309.89 103.68 309.89 102.45 306.17 102.45 306.17 99.88 309.43 99.88 309.43 98.65 306.17 98.65 306.17 96.06 309.89 96.06"/>
      //                         <path class="cls-3" d="M316.47,103.8c2,0,3.47-1.17,3.47-3.1V94.83h-1.36v5.62a2.11,2.11,0,1,1-4.22,0V94.83H313v5.87C313,102.63,314.48,103.8,316.47,103.8Z"/>
      //                         <path class="cls-3" d="M331.52,99.1a2,2,0,0,0,1-1.88,2.39,2.39,0,0,0-2.66-2.38H327v8.84h3.62a2.37,2.37,0,0,0,2.61-2.39,2.12,2.12,0,0,0-1.66-2.19Zm-.27-1.77a1.32,1.32,0,0,1-1.41,1.31h-1.56V96h1.56c1,0,1.41.56,1.41,1.3Zm-.85,5.13h-2.12V99.8h2.12a1.34,1.34,0,0,1,1.45,1.33A1.3,1.3,0,0,1,330.4,102.46Z"/>
      //                         <path class="cls-3" d="M340.13,103.8a4.54,4.54,0,1,0-4.6-4.54,4.52,4.52,0,0,0,4.6,4.54Zm0-1.3a3.25,3.25,0,1,1,3.24-3.24A3.22,3.22,0,0,1,340.13,102.5Z"/>
      //                         <polygon class="cls-3" points="349.28 102.45 349.28 94.83 347.93 94.83 347.93 103.68 352.42 103.68 352.42 102.45 349.28 102.45"/>
      //                         <path class="cls-3" d="M357.75,103.8a2.51,2.51,0,0,0,2.79-2.5c0-1.63-1.23-2.22-2.37-2.7s-1.88-.75-1.88-1.62a1.13,1.13,0,0,1,1.27-1.09,2.71,2.71,0,0,1,2,.94l.76-.94a3.81,3.81,0,0,0-2.73-1.17A2.38,2.38,0,0,0,355,97.11c0,1.53,1.18,2.07,2.37,2.58,1,.42,1.86.78,1.86,1.68s-.64,1.25-1.5,1.25a3,3,0,0,1-2.27-1.2l-.86,1A4.35,4.35,0,0,0,357.75,103.8Z"/>
      //                         <path class="cls-3" d="M367.69,103.8a4.54,4.54,0,1,0-4.6-4.54,4.52,4.52,0,0,0,4.6,4.54Zm0-1.3a3.25,3.25,0,1,1,3.24-3.24A3.22,3.22,0,0,1,367.69,102.5Z"/>
      //                         <path class="cls-3" d="M129.92,103.8a4.54,4.54,0,1,0-4.6-4.54,4.52,4.52,0,0,0,4.6,4.54Zm0-1.3a3.25,3.25,0,1,1,3.24-3.24A3.22,3.22,0,0,1,129.92,102.5Z"/>
      //                         <g>
      //                           <path class="cls-3" d="M143.66,103.8a2.51,2.51,0,0,0,2.79-2.5c0-1.63-1.23-2.22-2.37-2.7s-1.88-.75-1.88-1.62a1.13,1.13,0,0,1,1.27-1.09,2.71,2.71,0,0,1,2,.94l.76-.94a3.81,3.81,0,0,0-2.73-1.17,2.38,2.38,0,0,0-2.59,2.39c0,1.53,1.18,2.07,2.37,2.58,1,.42,1.86.78,1.86,1.68s-.64,1.25-1.5,1.25a3,3,0,0,1-2.27-1.2l-.86,1A4.35,4.35,0,0,0,143.66,103.8Z"/>
      //                           <polygon class="cls-3" points="154.68 96.06 154.68 94.83 149.61 94.83 149.61 103.68 154.68 103.68 154.68 102.45 150.97 102.45 150.97 99.88 154.22 99.88 154.22 98.65 150.97 98.65 150.97 96.06 154.68 96.06"/>
      //                           <path class="cls-3" d="M161.26,103.8c2,0,3.47-1.17,3.47-3.1V94.83h-1.35v5.62a2.12,2.12,0,1,1-4.23,0V94.83H157.8v5.87C157.8,102.63,159.27,103.8,161.26,103.8Z"/>
      //                         </g>
      //                       </g>
      //                     </g>
      //                   </g>
      //                 </svg>';
      
      //               break;
      //               case 'title':
      //                 $htmlLinha = $htmlLinha . '<div style="background: #f0efef !important;padding: 4px 0 !important;font-weight: bold;margin: 10px 0;'; 
      //               break;
      //               case 'info':
      //                 $htmlLinha = $htmlLinha . '<div style="padding: 5px;font-size: 0.7rem;'; 
      //               break;
      //               case 'strong':
      //                 $htmlLinha = $htmlLinha . '<div style="'; 
      //               break;
      //               case 'assinatura':
      //                 $htmlLinha = $htmlLinha . '<div style="';
      //               break;
      //             }
      
      //             if($line->type != 'logo'){
      
      //               if($line->direction){
      //                 $htmlLinha = $htmlLinha . 'text-align: ' . $line->direction . ';';
      //               }
      
      //               if($line->font){
      //                 $htmlLinha = $htmlLinha . 'font-size: ' . $line->font . 'px;';
      //               }
      
      //               if($line->color){
      //                 $htmlLinha = $htmlLinha . 'color: ' . $line->color . ';';
      //               }
      
      //               if($line->size){
      //                 $htmlLinha = $htmlLinha . 'width: ' . $line->size . '%;';
      //               }
      
      //               if($line->borderTop){
      //                 $htmlLinha = $htmlLinha . 'border-top: solid 1px #f0efef;';
                      
      //               }
      
      //               if($line->borderRight){
      //                 $htmlLinha = $htmlLinha . 'border-right: solid 1px #f0efef;';
      //               }
      
      //               if($line->borderBottom){
      //                 $htmlLinha = $htmlLinha . 'border-bottom: solid 1px #f0efef;';
      //               }
      
      //               if($line->borderLeft){
      //                 $htmlLinha = $htmlLinha . 'border-left: solid 1px #f0efef;';
      //               }
                    
      //             }

      //             $texto = $line->text;
      //             $title = $line->title;
      
      //             if(str_contains($line->text,'{')){
      //               if(isset($parametros['vehicle'])){
      //                 $texto = str_replace([
      //                   "{user.name}",
      //                   "{user.doc}",
      //                   "{user.dateCreate}",
      //                   "{user.address.address}",
      //                   "{user.address.number}",
      //                   "{user.address.district}",
      //                   "{user.address.cep}",
      //                   "{user.address.state}",
      //                   "{user.address.city}",
      //                   "{vehicle.plate}",
      //                   "{vehicle.engine_capacity}",
      //                   "{vehicle.value_fipe}",
      //                   "{vehicle.year}",
      //                   "{vehicle.automaker}",
      //                   "{vehicle.design}",
      //                   "{vehicle.plan}",
      //                   "{vehicle.chassi}",
      //                   "{vehicle.mode_use}",
      //                   "{plan.valorTotal}",
      //                   "{user.document}"
      //                 ],[
      //                   $vehicle->user->name,
      //                   format_doc($vehicle->user->document),
      //                   date("d/m/Y", strtotime($vehicle->user->created_at)),
      //                   $vehicle->user->address->address,
      //                   $vehicle->user->address->number,
      //                   $vehicle->user->address->district,
      //                   $vehicle->user->address->cep,
      //                   $vehicle->user->address->state->name,
      //                   $vehicle->user->address->city->name,
      //                   $vehicle->plate,
      //                   $vehicle->engine_capacity,
      //                   $vehicle->value_fipe,
      //                   $vehicle->year,
      //                   $vehicle->automaker->name,
      //                   $vehicle->design->name,
      //                   $vehicle->plan->name,
      //                   $vehicle->chassi,
      //                   $vehicle->mode_use,
      //                   format_money($valorTotal),
      //                   ("CPF: " . format_doc($vehicle->user->document))
      //                 ], $line->text);
      //               };      
      //             }

      //             if(str_contains($line->title,'{')){
      //               if(isset($parametros['vehicle'])){
      //                 $title = str_replace([
      //                   "{user.name}",
      //                   "{user.doc}",
      //                   "{user.dateCreate}",
      //                   "{user.address.address}",
      //                   "{user.address.number}",
      //                   "{user.address.district}",
      //                   "{user.address.cep}",
      //                   "{user.address.state}",
      //                   "{user.address.city}",
      //                   "{vehicle.plate}",
      //                   "{vehicle.engine_capacity}",
      //                   "{vehicle.value_fipe}",
      //                   "{vehicle.year}",
      //                   "{vehicle.automaker}",
      //                   "{vehicle.design}",
      //                   "{vehicle.plan}",
      //                   "{vehicle.chassi}",
      //                   "{vehicle.mode_use}",
      //                   "{plan.valorTotal}",
      //                   "{user.document}"
      //                 ],[
      //                   $vehicle->user->name,
      //                   format_doc($vehicle->user->document),
      //                   date("d/m/Y", strtotime($vehicle->user->created_at)),
      //                   $vehicle->user->address->address,
      //                   $vehicle->user->address->number,
      //                   $vehicle->user->address->district,
      //                   $vehicle->user->address->cep,
      //                   $vehicle->user->address->state->name,
      //                   $vehicle->user->address->city->name,
      //                   $vehicle->plate,
      //                   $vehicle->engine_capacity,
      //                   $vehicle->value_fipe,
      //                   $vehicle->year,
      //                   $vehicle->automaker->name,
      //                   $vehicle->design->name,
      //                   $vehicle->plan->name,
      //                   $vehicle->chassi,
      //                   $vehicle->mode_use,
      //                   format_money($valorTotal),
      //                   ("CPF: " . format_doc($vehicle->user->document))
      //                 ], $line->title);
      //               };      
      //             }
                  
                  
      //             if($line->type != 'logo'){
      //               if($line->type == 'info'){
      //                 $htmlLinha = $htmlLinha . '" ><div style="font-weight: bold;">'. $title . ':</div><div>' . $texto . '</div></div>';
      //               }else if($line->type == 'assinatura'){
      //                 $htmlLinha = $htmlLinha . 'padding: 0 10%;" >' . (($line->url)?'<img style="width: 100%;min-height: 80px;" src="' . $line->url . '"/>':'<div style="width: 30%;min-height: 80px;"></div>') . '<div style="border-bottom: solid 1px #000;"></div><div>' . $texto . '</div><div>' . $title . '</div>' . '</div>';
      //               }else{
      //                 $texto = $texto;
      //                 $htmlLinha = $htmlLinha . '" >'. $texto . '</div>';
      //               }
      //             }
      
      //             if($isFlex && $somaWidth >= 99){
      //               $isFlex = false;
      //               $somaWidth = 0;
      //               $htmlLinha = $htmlLinha . '</div>'; 
      //             }
      //           }
      //         }
  
  
  
  
  


      //     }


      //     $htmlLinha = $htmlLinha . '</div>';
      //     $dompdf->loadHtml($htmlLinha);
      //     $dompdf->setPaper('A4');
      //     $dompdf->render();



      //     // $query = Vehicle::selectRaw(getCampos(Vehicle::class,true));
      //     // $query->where("plate",$parametros['place']);
      //     // $vehicle = $query->first();

      //     // $retorno = Vehicle::findOrFail( (int) $vehicle->id);
      //     // $retorno->load(["design","automaker","user","user.address","user.prices","user.vehicles","user.vehicles.design","user.vehicles.automaker","user.vehicles.plan","user.vehicles.planProducts","plan"]);
          
      //     // return $this->getJsonApiResponse($retorno,["design","automaker","user","user.prices","plan"]);
      //     // return "";
      //     return $htmlLinha;
  
      //   } catch (Exception $e) {
      //     return $this->errorHandle($e, mensagemFinal("listarDesign"));
      //   }
  
      // }
}
