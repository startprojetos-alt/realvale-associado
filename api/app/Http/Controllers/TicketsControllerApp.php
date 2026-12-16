<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;

use App\Ticket;
use App\Expense;
use App\PriceTable;
use App\Claim;
use App\Vehicle;
use App\Shipment;
use App\Balance;
use App\GlobalConfigs;
use App\Table;
use DB;

class TicketsControllerApp extends Controller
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

    public function listar(Request $request){
        try {
  
          $include = $this->getInclude($request,Ticket::class);
          $parametros = $this->getParametros($request);
  
          $query = Ticket::selectRaw(getCampos(Ticket::class,true));

          if ($include) {
            $query->with($include);
          }
          
          if (isset($parametros['shipment_id'])) {
            $shipment = Shipment::find($parametros['shipment_id']);
            
            if($shipment->start_issue_date && $shipment->final_issue_date){
              $query->whereDate("issuance_date",">=",$shipment->start_issue_date)->whereDate('issuance_date',"<=",$shipment->final_issue_date);
            }
            if($shipment->start_due_date && $shipment->final_due_date){
              $query->whereDate('due_date',$shipment->start_due_date)->whereDate('due_date',$shipment->final_due_date);
            }
            
            if ($shipment->reference) {
              $query->where('reference',$shipment->reference);
            }
          }

          if (isset($parametros['paginacao'])) {
              $meta = $this->criaPaginacao($query, $parametros, Ticket::class);
          }else{
              $meta = null;
          }
          
          $resultado = $query->get();
  
          return $this->getJsonApiResponse($resultado,$this->getInclude($request),$meta);
  
        } catch (Exception $e) {
          return $this->errorHandle($e, mensagemFinal("listarLeitura"));
        }
  
      }

      public function visualizar(Request $request, $id){
        try {
          $includeSimple = $this->getInclude($request);
          $include = $this->getInclude($request,Ticket::class);
          $parametros = $this->getParametros($request);
  
          $user = $request->user();
          $ticket = Ticket::findOrFail( (int) $id);
          
          if ($include) {
            $ticket->load($include);
          }
          
          return $this->getJsonApiResponse($ticket,$this->getInclude($request));
  
        } catch (Exception $e) {
          return $this->errorHandle($e, mensagemFinal("proprioUsuario"));
        }
      }
    
      public function cadastrar(Request $request){
        try {
            $jsonApiRequest = new JsonApiRequestService($request);
            $attributes = $jsonApiRequest->getAttributes();
            $relacionamentos = $jsonApiRequest->getRelationships();
            $parametros = $this->getParametros($request);
            $include = $this->getInclude($request,Ticket::class);
            $userRquest = $request->user();
            $dadosLog = [];
            $logRelacionamentos = [];
            // $userDB = $relacionamentos["user"]['data'];
            
            if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'])) {
              throw new Exception("backEnd.erro.user.notPermission");
            }
            $ticket = Ticket::orderBy('document_number','desc')->first();
            if (!$ticket) {
              $documentNumber = '1';
            }else{
              $documentNumber = $ticket->document_number;
            }
            
            $ticket = new Ticket();
            $globalConfigs = GlobalConfigs::first()->load(["account"]);
            
            $ticket->status =  $attributes['status'];
            $ticket->discount =  $attributes['discount'];
            $ticket->fees =  $attributes['fees'];

            $ticket->processing_date = date("Y-m-d");
            $ticket->module =  $attributes['module'];
            $ticket->type =  $attributes['type'];
            $ticket->due_date =  $attributes['due_date'];
            $ticket->reference =  $attributes['reference'];
            $ticket->referent =  $attributes['referent'];
            $ticket->instructions =  $attributes['instructions'];
            $ticket->consider_closing =  $attributes['consider_closing'];
            $ticket->document_number =  (int) $documentNumber + 1;

            if (isset($relacionamentos["associate"]['data'])) {
              $ticket->associate_id = $relacionamentos["associate"]['data']["id"];
            }

            if (isset($relacionamentos["account"])) {
              $ticket->account_id = $relacionamentos["account"]['data']["id"];
            }

            if (isset($relacionamentos["vehicle"]['data'])) {
              $ticket->vehicle_id = $relacionamentos["vehicle"]['data']["id"];
              if (!$ticket->associate_id) {
                $vehicle = Vehicle::find($relacionamentos["vehicle"]['data']["id"]);
                $ticket->associate_id = $vehicle->user_id;
              }
            }

            if(!$ticket->save()){
              return $this->invalidOperation("backEnd.erro.ticket.salvar");
            }
             
            $valorFinal = 0;
            foreach ($relacionamentos["expenses"]['data'] as $expenseDB) {
              // print_r($expenseDB);
              $valorFinal += number_format($expenseDB["attributes"]["value"]);
              $expense = new Expense();
              $expense->value = $expenseDB["attributes"]["value"];
              $expense->title = $expenseDB["attributes"]["title"];
              
              if (isset($expenseDB["relationships"]["vehicle"]["data"])) {
                $expense->vehicle_id = $expenseDB["relationships"]["vehicle"]["data"]["id"];
              }
              if (isset($expenseDB["relationships"]["recipient"]["data"])) {
                $expense->user_id = $expenseDB["relationships"]["recipient"]["data"]["id"];
              }
              $expense->ticket_id = $ticket->id;
                
              if(!$expense->save()){
                return $this->invalidOperation("backEnd.erro.expense.salvar");
              }
            }

            $ticket->value = $valorFinal;
            
            //INICIO CODIGO CONVERTIDO
            $blq_codage = $globalConfigs->account->agency;
            $c_digced = $globalConfigs->account->beneficiary_code;
            $blq_cartei = $globalConfigs->account->wallet;
            $blq_numero = $ticket->document_number;
            $vgceden = $this->delsimbol($c_digced);
            $vgceden = $this->cedente_sdg(8,$vgceden);
            $f_vcto = $this->fatorVenc($ticket->due_date);
            //composição do nosso nro pra Viacredi
            $nos_nro = strrev(substr(strrev("000000000$blq_numero"),0,9));
            
            $nosso_numero = $this->padleft($globalConfigs->account->convention,'0',6). $vgceden. $nos_nro;

            $valor = "0000000000000000".number_format($ticket->value, 2, '.', '');

            $cod_bar = substr('0850',0,3) . "90" . $f_vcto . $this->addzeros(10,round($valor*100)) . $nosso_numero . $blq_cartei;

            // convenio com 6 digitos

            $nos_nro = $vgceden.strrev(substr(strrev("00000000$blq_numero"),0,9));
            $cedente_sd = $this->cedente_sdg(8,"0000000000".intval($c_digced));
            $dv_nosso_nro = $this->dv11_bb($cedente_sd);

            $lin_dig = $this->monta_ld_cb($cod_bar, $valor, $f_vcto);
            if ($dv_nosso_nro == '10')
                $dv_nosso_nro = 'X';
            $ax = $this->dv11_bb($blq_codage);
            if ($ax=='10')
                $ax = 'X';

            $age_ced = $blq_codage.'-'.$ax.'/'.intval($cedente_sd).'-'.$dv_nosso_nro;
            $ticket->our_number = limit_num(intval($blq_numero),9);
            $ticket->digitable_line = $lin_dig;
            
            if(!$ticket->save()){
              return $this->invalidOperation("backEnd.erro.ticket.salvar");
            }
            
            $resultado = Ticket::findOrFail( (int) $ticket->id);
  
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
            $include = $this->getInclude($request,Ticket::class);
            $userRquest = $request->user();
            $dadosLog = [];
            $logRelacionamentos = [];
            // $userDB = $relacionamentos["user"]['data'];
            
            if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'])) {
              throw new Exception("backEnd.erro.user.notPermission");
            }
  
            $ticket = Ticket::find($id);

            if($ticket->status != $attributes['status'] && $attributes['status'] == 'pago'){
              $balances = Balance::where('ticket_id',$ticket->id)->where('status','solicitado')->get();
              if(isset($balances)){
                if(count($balances)){
                  foreach ($balances as $balance) {
                    $balance->status = 'liberando'; 
                    if(!$balance->save()){
                      return $this->invalidOperation("backEnd.erro.balance.salvar");
                    }
                  }
                }
              }
            }

            $ticket->status =  $attributes['status'];
            $ticket->discount =  $attributes['discount'];
            $ticket->fees =  $attributes['fees'];

            $ticket->processing_date = date("Y-m-d");
            $ticket->module =  $attributes['module'];
            $ticket->type =  $attributes['type'];
            $ticket->due_date =  $attributes['due_date'];
            $ticket->reference =  $attributes['reference'];
            $ticket->referent =  $attributes['referent'];
            $ticket->instructions =  $attributes['instructions'];
            $ticket->consider_closing =  $attributes['consider_closing'];

            if (isset($relacionamentos["associate"]['data'])) {
              $ticket->associate_id = $relacionamentos["associate"]['data']["id"];
            }

            if (isset($relacionamentos["account"])) {
              $ticket->account_id = $relacionamentos["account"]['data']["id"];
            }

            if (isset($relacionamentos["vehicle"]['data'])) {
              $ticket->vehicle_id = $relacionamentos["vehicle"]['data']["id"];
              if (!$ticket->associate_id) {
                $vehicle = Vehicle::find($relacionamentos["vehicle"]['data']["id"]);
                $ticket->associate_id = $vehicle->user_id;
              }
            }

            $valorFinal = 0;




            $ticket->load(['expenses']);

            $expenses  = $ticket->expenses->pluck('id')->toArray();
  
            $expensesNovos    = array_column($relacionamentos["expenses"]['data'], 'id');
            
            $expensesExcluidos = array_diff($expenses, $expensesNovos);
            $expensesExcluidosQuery = Expense::whereIn('id',$expensesExcluidos);
            $expensesExcluidos = $expensesExcluidosQuery->get();
            
            foreach ($expensesExcluidos as $expenseExcluido) {
              $expenseExcluido->delete();
            }

            foreach ($relacionamentos["expenses"]['data'] as $expenseDB) {
              if(!$expenseDB["id"]){
                $expense = new Expense();
              }else{
                $expense = Expense::find($expenseDB["id"]);
              }

              $valorFinal += number_format($expenseDB["attributes"]["value"]);
              $expense->value = $expenseDB["attributes"]["value"];
              $expense->title = $expenseDB["attributes"]["title"];
              
              if (isset($expenseDB["relationships"]["vehicle"]["data"])) {
                $expense->vehicle_id = $expenseDB["relationships"]["vehicle"]["data"]["id"];
              }
              if (isset($expenseDB["relationships"]["recipient"]["data"])) {
                $expense->user_id = $expenseDB["relationships"]["recipient"]["data"]["id"];
              }
              $expense->ticket_id = $ticket->id;
                
              if(!$expense->save()){
                return $this->invalidOperation("backEnd.erro.expense.salvar");
              }
            }
  
            $ticket->value = $valorFinal;
  
            if(!$ticket->save()){
              return $this->invalidOperation("backEnd.erro.ticket.salvar");
            }

            $resultado = Ticket::findOrFail( (int) $ticket->id);
  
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
            $include = $this->getInclude($request,Survey::class);
            $userRequest = $request->user();
  
            if (!($userRequest->pegaPermissoes()['is_administrador'] || $userRequest->pegaPermissoes()['is_funcionario'])) {
                throw new Exception("backEnd.erro.user.notPermission");
            }
  
            $ticket = Ticket::findOrFail($id);

            $expenses = Expense::where("ticket_id",$ticket->id)->get();
            
            foreach ($expenses as $expense) {
              if (!$expense->delete()) {
                  return $this->invalidOperation("backEnd.erro.expense.delete");
              }
            }

            if (!$ticket->delete()) {
                return $this->invalidOperation("backEnd.erro.ticket.delete");
            }
            
            return $this->getJsonApiResponse([]);
        } catch (Exception $e) {
          return $this->errorHandle($e,mensagemFinal("excluirAnexo"));
        }
      }
      
      public function geraRelatorio(Request $request){
        try {
            $post = $request->json();
            $parametros = $this->getParametros($request);
            
            // $jsonApiRequest = new JsonApiRequestService($request);
            // $attributes = $jsonApiRequest->getAttributes();
            // $relacionamentos = $jsonApiRequest->getRelationships();
            // $parametros = $this->getParametros($request);
            // $include = $this->getInclude($request,Ticket::class);
            $userRquest = $request->user();
            // $dadosLog = [];
            // $logRelacionamentos = [];
            // $userDB = $relacionamentos["user"]['data'];

            if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'])) {
              throw new Exception("backEnd.erro.user.notPermission");
            }

            $boletosAbertos = $post->get('boletos_abertos');
            $periodoAberto = $post->get('periodo_aberto');

            $associadoId = $post->get('associado_id');
            $emissaoFinal = $post->get('emissao_final');
            $emissaoInicial = $post->get('emissao_inicial');
            $modelo = $post->get('modelo');
            $pagamentoFinal = $post->get('pagamento_final');
            $pagamentoInicial = $post->get('pagamento_inicial');
            $vencimentoFinal = $post->get('vencimento_final');
            $vencimentoInicial = $post->get('vencimento_inicial');

            $veiculosSinistro = $post->get('veiculos_sinistro');
            $boletosAvulso = $post->get('boletos_avulso');


            
            // $loteInicial = $post->get('lote_inicial');
            // $loteFinal = $post->get('lote_final');


            $regionalVeiculo = $post->get('regional_veiculo');
            $situacao = $post->get('situacao');
            $statusAssociado = $post->get('status_associado');
            $statusVeiculo = $post->get('status_veiculo');
            $tipo = $post->get('tipo');
            $tipoVeiculo = $post->get('tipo_veiculo');

            $ticket = Ticket::selectRaw(getCampos(Ticket::class,true))->where("tickets.module",$modelo);
            
            if ($associadoId) {
              $ticket->where("tickets.associate_id",$associadoId);
            }

            if ($emissaoInicial && $emissaoFinal) {
              $ticket->whereDate("tickets.processing_date",">=",$emissaoInicial)->whereDate('tickets.processing_date',"<=",$emissaoFinal);
            }

            if($pagamentoFinal && $pagamentoInicial){
              $ticket->whereDate("tickets.payment_date",">=",$pagamentoInicial)->whereDate("tickets.payment_date","<=",$pagamentoFinal);
            }

            if(!$veiculosSinistro){
              $ocorrencias = Claim::where("status", 'ativo');
              if ($associadoId) {
                $veiculos = Vehicle::where('user_id',$associadoId)->pluck('id')->toArray();
                $ocorrencias->whereIn("vehicle_id", $veiculos);
              }
              $veiculosBloqueado = $ocorrencias->pluck('vehicle_id')->toArray();
              $ticket->whereNotIn("vehicle_id",$veiculosBloqueado);
            }

            if($vencimentoFinal && $vencimentoInicial){
              $ticket->whereDate("tickets.due_date",">=",$vencimentoInicial)->whereDate("tickets.due_date","<=",$vencimentoFinal);
            }

            if ($situacao) {
              $ticket->whereIn("tickets.status",$situacao);
            }

            if ($tipo) {
              $ticket->whereIn('tickets.type',$tipo);
            }

            if ($regionalVeiculo) {
              $ticket->leftJoin('vehicles','vehicles.id','=','tickets.vehicle_id');
              $ticket->whereIn('vehicles.regional_id',$regionalVeiculo);
            }

            if ($statusAssociado) {
              $ticket->leftJoin('users','users.id','=','tickets.associate_id');
              $ticket->whereIn('users.status',$statusAssociado);
            }

            if ($statusVeiculo) {
              if (!$regionalVeiculo) {
                $ticket->join('vehicles','vehicles.id','=','tickets.vehicle_id');
              }
              $ticket->whereIn('vehicles.status',$statusVeiculo);
            }

            if ($tipoVeiculo) {
              $PriceTables = PriceTable::whereIn('id',$tipoVeiculo)->get()->load(['designs','designs.vehicles']);
              $vehiclesAchados = [];              
              foreach ($PriceTables as $PriceTable) {
                foreach ($PriceTable->designs as $design) {
                  foreach ($design->vehicles as $vehicle) {
                    if(!in_array($vehicle->id, $vehiclesAchados, true)){
                      array_push($vehiclesAchados, $vehicle->id);
                    }
                  }
                }
              }
              
              $ticket->whereIn('tickets.vehicle_id',$vehiclesAchados);
            }

            $resultado = $ticket->distinct()->get()->load(["associate","vehicle"]);
  
            return $this->getJsonApiResponse($resultado);
        } catch (Exception $e) {
          return $this->errorHandle($e,mensagemFinal("cadastrarNota"));
        }
      }

      public function relatorio(Request $request){
        $usuario = $request->user();
        $post = $request->json();
        $parametros = $this->getParametros($request);
        $includes = ['associate','associate.address','associate.address.state','associate.address.city','vehicle','vehicle.automaker','vehicle.design','vehicle.regional','vehicle.plan'];
                
        if (!($usuario->pegaPermissoes()['is_administrador'] || $usuario->pegaPermissoes()['is_funcionario'])) {
          throw new Exception("backEnd.erro.user.notPermission");
        }

        $variaveis = $post->get('variaveis');
        $tipoBoletosSelecionados = $post->get('tipoBoletosSelecionados');
        $statusSelecionados = $post->get('statusSelecionados');
        $regionaisSelecionadas = $post->get('regionaisSelecionadas');
  
        $ticket = Ticket::selectRaw(getCampos(Ticket::class,true));
  
        if(isset($variaveis['name'])){
          $ticket->whereRelation('associate', 'name', 'LIKE', '%'. $variaveis['name'] .'%');
        }

        if(isset($variaveis['documento'])){
          $ticket->whereRelation('associate', 'document', 'LIKE', '%'. $variaveis['documento'] .'%');
        }

        if(isset($variaveis['dataNascimentoInicial'])){
          $ticket->whereRelation('associate', 'birth_date', '>=', $variaveis['dataNascimentoInicial']);
        }

        if(isset($variaveis['dataNascimentoFinal'])){
          $ticket->whereRelation('associate', 'birth_date', '<=', $variaveis['dataNascimentoFinal']);
        }

        if(isset($variaveis['nossoNumeroInicial'])){
          $ticket->where('our_number', '>=',$variaveis['nossoNumeroInicial']);
        }

        if(isset($variaveis['nossoNumeroFinal'])){
          $ticket->where('our_number', '<=', $variaveis['nossoNumeroFinal']);
        }

        if(isset($variaveis['dataEmissaoInicial'])){
          $ticket->whereDate('issuance_date', '>=', $variaveis['dataEmissaoInicial']);
        }

        if(isset($variaveis['dataEmissaoFinal'])){
          $ticket->whereDate('issuance_date', '<=', $variaveis['dataEmissaoFinal']);
        }

        if(isset($variaveis['dataPagamentoInicial'])){
          $ticket->whereDate('payment_date', '>=', $variaveis['dataPagamentoInicial']);
        }

        if(isset($variaveis['dataPagamentoFinal'])){
          $ticket->whereDate('payment_date', '<=', $variaveis['dataPagamentoFinal']);
        }

        if(isset($variaveis['dataVencimentoInicial'])){
          $ticket->whereDate('due_date', '>=', $variaveis['dataVencimentoInicial']);
        }

        if(isset($variaveis['dataVencimentoFinal'])){
          $ticket->whereDate('due_date', '<=', $variaveis['dataVencimentoFinal']);
        }

        if(isset($variaveis['valorInicial'])){
          $ticket->where('value', '>=', $variaveis['valorInicial']);
        }

        if(isset($variaveis['valorFinal'])){
          $ticket->where('value', '<=', $variaveis['valorFinal']);
        }

        if(isset($variaveis['state'])){
          $ticket->whereRelation('associate.address.state', 'name', 'LIKE', '%'. $variaveis['state'] .'%');
        }

        if(isset($variaveis['city'])){
          $ticket->whereRelation('associate.address.city', 'name', 'LIKE', '%'. $variaveis['city'] .'%');
        }

        if(isset($variaveis['address'])){
          $ticket->whereRelation('associate.address', 'address', 'LIKE', '%'. $variaveis['address'] .'%');
        }

        if(isset($variaveis['district'])){
          $ticket->whereRelation('associate.address', 'district', 'LIKE', '%'. $variaveis['district'] .'%');
        }

        if(isset($variaveis['number'])){
          $ticket->whereRelation('associate.address', 'number', 'LIKE', '%'. $variaveis['number'] .'%');
        }

        if(isset($variaveis['telephone'])){
          $ticket->whereRelation('associate', 'telephone', 'LIKE', '%'. $variaveis['telephone'] .'%');
        }

        if(isset($variaveis['email'])){
          $ticket->whereRelation('associate', 'email', 'LIKE', '%'. $variaveis['email'] .'%');
        }

        if(isset($variaveis['placa'])){
          $ticket->whereRelation('vehicle', 'plate', 'LIKE', '%'. $variaveis['placa'] .'%');
        }

        if(isset($variaveis['chassi'])){
          $ticket->whereRelation('vehicle', 'chassi', 'LIKE', '%'. $variaveis['chassi'] .'%');
        }

        if(isset($variaveis['marca'])){
          $ticket->whereRelation('vehicle.design', 'name', 'LIKE', '%'. $variaveis['marca']['name'] .'%');
        }

        if(isset($variaveis['modelo'])){
          $ticket->whereRelation('vehicle.automaker', 'name', 'LIKE', '%'. $variaveis['modelo']['name'] .'%');
        }

        if(isset($variaveis['ano'])){
          $ticket->whereRelation('vehicle', 'year', 'LIKE', '%'. $variaveis['ano'] .'%');
        }

        if(isset($variaveis['modoUso'])){
          $ticket->whereRelation('vehicle', 'mode_use', $variaveis['modoUso']);
        }

        if(isset($variaveis['fipeInicial'])){
          $ticket->whereRelation('vehicle', 'value_fipe', $variaveis['fipeInicial']);
        }

        if(isset($variaveis['fipeFinal'])){
          $ticket->whereRelation('vehicle', 'value_fipe', $variaveis['fipeFinal']);
        }

        if(count($tipoBoletosSelecionados) > 0){
          $ticket->whereIn('type', $tipoBoletosSelecionados);
        }

        if(count($statusSelecionados) > 0){
          $ticket->whereIn('status', $statusSelecionados);
        }

        if(count($regionaisSelecionadas) > 0){
          $ticket->join('vehicles','vehicles.id','=','tickets.vehicle_id');
          $ticket->whereIn('vehicles.regional_id',$regionaisSelecionadas);
        }
        
        $resultado = $ticket->get();
        
        $resultado->load($includes);
  
        return $this->getJsonApiResponse($resultado,$includes);
    
      }

      public function gerador(Request $request){
        $usuario = $request->user();
        $post = $request->json();
        $parametros = $this->getParametros($request);
        $includes = ['associate','associate.address','associate.address.state','associate.address.city','vehicle','vehicle.automaker','vehicle.design','vehicle.regional','vehicle.plan'];
                
        if (!($usuario->pegaPermissoes()['is_administrador'] || $usuario->pegaPermissoes()['is_funcionario'])) {
          throw new Exception("backEnd.erro.user.notPermission");
        }

        $veiculos = $post->get('vehicles');


  
        $vehicles = Vehicle::selectRaw(getCampos(Vehicle::class,true))->whereIn('id',$veiculos)->get()->load(['planProducts','planProducts.product','plan','prices','prices.responsible']);

        $documentNumber = Ticket::orderBy('document_number','desc')->first()->document_number;
        $globalConfigs = GlobalConfigs::first()->load(["account"]);
        foreach ($vehicles as $vehicle) {
          $ticketAdesao = Ticket::where('type','adesao')->where('vehicle_id',$vehicle->id)->first();

          if (!$ticketAdesao) {
            $ticketAdesaoNovo = new Ticket();
            
            $ticketAdesaoNovo->status = 'emitido';
            $ticketAdesaoNovo->processing_date = date("Y-m-d");
            $ticketAdesaoNovo->module = 'veiculos';
            $ticketAdesaoNovo->type = 'adesao';
            $ticketAdesaoNovo->due_date = date("Y-m-" . $vehicle->due_date);
            $ticketAdesaoNovo->reference = date("m/Y");
            $ticketAdesaoNovo->referent =  'boleto de adesao gerado no gerador';
            $ticketAdesaoNovo->instructions =  'pagar em qualquer banco';
            $ticketAdesaoNovo->document_number =  (int) $documentNumber + 1;
            $ticketAdesaoNovo->associate_id = $vehicle->user_id;
            $ticketAdesaoNovo->account_id = $globalConfigs->account_id;
            $ticketAdesaoNovo->vehicle_id = $vehicle->id;
            $ticketAdesaoNovo->value = $globalConfigs->membership_value;
  
            $blq_codage = $globalConfigs->account->agency;
            $c_digced = $globalConfigs->account->beneficiary_code;
            $blq_cartei = $globalConfigs->account->wallet;
            $blq_numero = $ticketAdesaoNovo->document_number;
            $vgceden = $this->delsimbol($c_digced);
            $vgceden = $this->cedente_sdg(8,$vgceden);
            $f_vcto = $this->fatorVenc($ticketAdesaoNovo->due_date);
            //composição do nosso nro pra Viacredi
            $nos_nro = strrev(substr(strrev("000000000$blq_numero"),0,9));
            
            $nosso_numero = $this->padleft($globalConfigs->account->convention,'0',6). $vgceden. $nos_nro;
  
            $valor = "0000000000000000".number_format($ticketAdesaoNovo->value, 2, '.', '');
  
            $cod_bar = substr('0850',0,3) . "90" . $f_vcto . $this->addzeros(10,round($valor*100)) . $nosso_numero . $blq_cartei;
  
            // convenio com 6 digitos
  
            $nos_nro = $vgceden.strrev(substr(strrev("00000000$blq_numero"),0,9));
            $cedente_sd = $this->cedente_sdg(8,"0000000000".intval($c_digced));
            $dv_nosso_nro = $this->dv11_bb($cedente_sd);
  
            $lin_dig = $this->monta_ld_cb($cod_bar, $valor, $f_vcto);
            if ($dv_nosso_nro == '10')
                $dv_nosso_nro = 'X';
            $ax = $this->dv11_bb($blq_codage);
            if ($ax=='10')
                $ax = 'X';
  
            $age_ced = $blq_codage.'-'.$ax.'/'.intval($cedente_sd).'-'.$dv_nosso_nro;
            
            $ticketAdesaoNovo->our_number = limit_num(intval($blq_numero),9);
            $ticketAdesaoNovo->digitable_line = $lin_dig;
            
            if(!$ticketAdesaoNovo->save()){
              return $this->invalidOperation("backEnd.erro.ticketAdesao.salvar");
            }

            $expense = new Expense();
            
            $expense->value = $globalConfigs->membership_value;
            $expense->title = "valor de adesão que deve ser pago";
            $expense->vehicle_id = $vehicle->id;
            $expense->user_id = $vehicle->user_id;
            $expense->ticket_id = $ticketAdesaoNovo->id;
                
            if(!$expense->save()){
              return $this->invalidOperation("backEnd.erro.expense.salvar");
            }

            $documentNumber = $documentNumber + 1;

            if (isset($vehicle->prices[0])) {
              $price = $vehicle->prices[0];
              if($price->responsible){
                if ($price->responsible->value_payment_accession) {
                  $balance = new Balance();
  
                  $balance->status = "solicitado";
                  $balance->value = $price->responsible->value_payment_accession;
                  $balance->user_id = $price->responsible->id;
                  $balance->ticket_id = $ticketAdesaoNovo->id;
  
                  if(!$balance->save()){
                    return $this->invalidOperation("backEnd.erro.balance.salvar");
                  }
                }

                if($price->responsible->manager_id){
                  if ($price->responsible->value_payment_accession_manager) {
                    $balance = new Balance();
      
                    $balance->status = "solicitado";
                    $balance->value = $price->responsible->value_payment_accession_manager;
                    $balance->user_id = $price->responsible->manager_id;
                    $balance->ticket_id = $ticketAdesaoNovo->id;
      
                    if(!$balance->save()){
                      return $this->invalidOperation("backEnd.erro.balance.salvar");
                    }
                  }
                }

              }
            }
          }


          $value = 0;
          $valorBase = 0;

          $planProducts = $vehicle->planProducts;
          $plan = $vehicle->plan;

          $tableQuery = Table::selectRaw(getCampos(Table::class,true));

          $PricesRegionals = DB::table('price_table_regional')->where("regional_id",$vehicle->regional_id)->get('price_table_id')->pluck('price_table_id')->all();
          $priceTableDesigns = DB::table('price_table_designs')->where("design_id",$vehicle->design_id)->get('price_table_id')->pluck('price_table_id')->all();
          $priceTableId = array_not_unique(array_merge($PricesRegionals, $priceTableDesigns));
          $priceTable = PriceTable::whereIn("id",$priceTableId)->where('driver',(($vehicle->mode_use == "empresa") ? true : false))->get('id')->pluck('id')->all();

          if($priceTableId){
            $tableQuery->where("start_range", "<=", $vehicle->value_fipe)->where("end_range",">=",$vehicle->value_fipe)->whereIn("price_table_id",$priceTable);
            $table = $tableQuery->first(); 
          }else{
            throw new Exception("backEnd.erro.vehicle.notFold");
          }

          if ($table->type_monthly == 'porcentagem') {
            $valorBase = ($vehicle->value_fipe / 100) * $table->value_monthly;
          } else {
            $valorBase = $table->value_monthly;
          }

          if ($valorBase < $table->minimum_monthly) {
            $valorBase = $table->minimum_monthly;
          }

          $PlanValor = $valorBase + $plan->additional_value;

          foreach ($planProducts as $element) {
            $valorPlano = 0;
            if ($element->format == 'porcentagem') {
              $valorPlano = ($element->value * $PlanValor) / 100;
            } else {
              $valorPlano = $element->value;
            }
      
            $value = $value + $valorPlano;
          }

          if($table->use_tracker){
            $value = $value + $table->tracker_value;
          }

          $ticket = new Ticket();
          
          $ticket->status = 'emitido';
          $ticket->processing_date = date("Y-m-d");
          $ticket->module = 'veiculos';
          $ticket->type = 'mensalidade';
          $ticket->due_date = date("Y-m-" . $vehicle->due_date);
          $ticket->reference = date("m/Y");
          $ticket->referent =  'boleto de mensalidade gerado no gerador';
          $ticket->instructions =  'pagar em qualquer banco';
          $ticket->document_number =  (int) $documentNumber + 1;
          $ticket->associate_id = $vehicle->user_id;
          $ticket->account_id = $globalConfigs->account_id;
          $ticket->vehicle_id = $vehicle->id;
          $ticket->value = $value;

          $blq_codage = $globalConfigs->account->agency;
          $c_digced = $globalConfigs->account->beneficiary_code;
          $blq_cartei = $globalConfigs->account->wallet;
          $blq_numero = $ticket->document_number;
          $vgceden = $this->delsimbol($c_digced);
          $vgceden = $this->cedente_sdg(8,$vgceden);
          $f_vcto = $this->fatorVenc($ticket->due_date);
          //composição do nosso nro pra Viacredi
          $nos_nro = strrev(substr(strrev("000000000$blq_numero"),0,9));
          
          $nosso_numero = $this->padleft($globalConfigs->account->convention,'0',6). $vgceden. $nos_nro;

          $valor = "0000000000000000".number_format($ticket->value, 2, '.', '');

          $cod_bar = substr('0850',0,3) . "90" . $f_vcto . $this->addzeros(10,round($valor*100)) . $nosso_numero . $blq_cartei;

          // convenio com 6 digitos

          $nos_nro = $vgceden.strrev(substr(strrev("00000000$blq_numero"),0,9));
          $cedente_sd = $this->cedente_sdg(8,"0000000000".intval($c_digced));
          $dv_nosso_nro = $this->dv11_bb($cedente_sd);

          $lin_dig = $this->monta_ld_cb($cod_bar, $valor, $f_vcto);
          if ($dv_nosso_nro == '10')
              $dv_nosso_nro = 'X';
          $ax = $this->dv11_bb($blq_codage);
          if ($ax=='10')
              $ax = 'X';

          $age_ced = $blq_codage.'-'.$ax.'/'.intval($cedente_sd).'-'.$dv_nosso_nro;
          
          $ticket->our_number = limit_num(intval($blq_numero),9);
          $ticket->digitable_line = $lin_dig;
          
          if(!$ticket->save()){
            return $this->invalidOperation("backEnd.erro.ticket.salvar");
          }
          
          foreach ($planProducts as $element) {
            $valorPlano = 0;
            if ($element->format == 'porcentagem') {
              $valorPlano = ($element->value * $PlanValor) / 100;
            } else {
              $valorPlano = $element->value;
            }
            
            $expense = new Expense();
            
            $expense->value = $valorPlano;
            $expense->title = "valor equivalente ao produto " . $element->product->name;
            $expense->product_id = $element->product->id;
            $expense->vehicle_id = $vehicle->id;
            $expense->user_id = $vehicle->user_id;
            $expense->ticket_id = $ticket->id;
            
            if(!$expense->save()){
              return $this->invalidOperation("backEnd.erro.expense.salvar");
            }

          }

          if($table->use_tracker){
            $expense = new Expense();
            
            $expense->value = $table->tracker_value;
            $expense->title = "valor obrigatorio do rastreador";
            $expense->vehicle_id = $vehicle->id;
            $expense->user_id = $vehicle->user_id;
            $expense->ticket_id = $ticket->id;
            
            if(!$expense->save()){
              return $this->invalidOperation("backEnd.erro.expense.salvar");
            }
          }

          $documentNumber = $documentNumber + 1;
          
          if (isset($vehicle->prices[0])) {
            $price = $vehicle->prices[0];
            if($price->responsible){
              if ($price->responsible->format_payment_residual && $price->responsible->value_payment_residual) {
                $balance = new Balance();
                $valor = 0;
                
                if($price->responsible->format_payment_residual == 'porcentagem'){
                  $valor = ($ticket->value / 100) * $price->responsible->value_payment_residual;
                }else{
                  $valor = $price->responsible->value_payment_residual;
                }
  
                $balance->status = "solicitado";
                $balance->value = $valor;
                $balance->user_id = $price->responsible->id;
                $balance->ticket_id = $ticket->id;
  
                if(!$balance->save()){
                  return $this->invalidOperation("backEnd.erro.balance.salvar");
                }
              }

              if($price->responsible->manager_id){
                if ($price->responsible->value_payment_residual_manager && $price->responsible->format_payment_residual_manager) {
                  $balance = new Balance();
                  $valor = 0;
    
                  if($price->responsible->format_payment_residual_manager == 'porcentagem'){
                    $valor = ($ticket->value / 100) * $price->responsible->value_payment_residual_manager;
                  }else{
                    $valor = $price->responsible->value_payment_residual_manager;
                  }
    
                  $balance->status = "solicitado";
                  $balance->value = $valor;
                  $balance->user_id = $price->responsible->manager_id;
                  $balance->ticket_id = $ticket->id;
    
                  if(!$balance->save()){
                    return $this->invalidOperation("backEnd.erro.balance.salvar");
                  }
                }
              }
            }
          }
 
        }

        // $resultado = $vehicles->get();
        
        // $resultado->load($includes);
  
        return $this->getJsonApiResponse([],$includes);
    
      }
}