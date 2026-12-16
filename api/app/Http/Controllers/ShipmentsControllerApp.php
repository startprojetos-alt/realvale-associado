<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Services\JsonApiRequestService;
use App\Services\LogService;
use App\Services\GeradorBoletoService;

use App\Shipment;
use App\ShipmentConect;
use App\Ticket;
use App\GlobalConfigs;

class ShipmentsControllerApp extends Controller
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
          $includeSimple = $this->getInclude($request);
          $include = $this->getInclude($request,Shipment::class);
          $parametros = $this->getParametros($request);

          $user = $request->user();
                     
        if (!($user->pegaPermissoes()['is_administrador'] || $user->pegaPermissoes()['is_funcionario'])) {
          throw new Exception("backEnd.erro.user.notPermission");
        }

          $query = Shipment::selectRaw(getCampos(Shipment::class,true));
          
          if (isset($parametros['paginacao'])) {
            $meta = $this->criaPaginacao($query, $parametros, Shipment::class);
          }else{
              $meta = null;
          }

          $resultado = $query->get();
          if ($include) {
            $resultado->load($include);
          }
          
          return $this->getJsonApiResponse($resultado,$this->getInclude($request),$meta);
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
          $include = $this->getInclude($request,Shipment::class);
          $userRquest = $request->user();
          $dadosLog = [];
          $logRelacionamentos = [];
          // $userDB = $relacionamentos["user"]['data'];
          
          if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'])) {
            throw new Exception("backEnd.erro.user.notPermission");
          }

          $shipment = new Shipment();

          $shipment->type = $attributes['type']; 
          $shipment->title = $attributes['title']; 
          $shipment->start_issue_date = $attributes['start_issue_date']; 
          $shipment->final_issue_date = $attributes['final_issue_date'];
          $shipment->our_initial_number = $attributes['our_initial_number']; 
          $shipment->our_final_number = $attributes['our_final_number']; 
          $shipment->batch = $attributes['batch']; 
          $shipment->module = $attributes['module']; 
          $shipment->reference = $attributes['reference']; 
          $shipment->sequential = $attributes['sequential'];
          $shipment->account_id = $relacionamentos['account']['data']['id']; 
          if ($attributes['start_due_date']) {
            $shipment->start_due_date = $attributes['start_due_date']; 
          }
          if ($attributes['final_due_date']) {
            $shipment->final_due_date = $attributes['final_due_date']; 
          } 

          if(!$shipment->save()){
            return $this->invalidOperation("backEnd.erro.shipment.salvar");
          }
          
          if(isset($relacionamentos["shipmentConections"]['data'])){
            foreach ($relacionamentos["shipmentConections"]['data'] as $shipmentConection) {
              $shipmentConect = new ShipmentConect();
              $shipmentConect->type = $shipmentConection['attributes']['type'];
              $shipmentConect->shipment_id = $shipment->id;
              if(!$shipmentConect->save()){
                return $this->invalidOperation("backEnd.erro.shipmentConect.salvar");
              }
            }
          }

          $resultado = Shipment::findOrFail( (int) $shipment->id);

          // $boletos = Ticket::selectRaw(getCampos(Ticket::class,true));
          // $boletos->
          // if ($include) {
          //     $resultado->load($include);
          // }

          return $this->getJsonApiResponse($resultado,$this->getInclude($request));
      } catch (Exception $e) {
        return $this->errorHandle($e,mensagemFinal("cadastrarNota"));
      }
    }
    
    public function visualizar(Request $request, $id){
      try {
        $includeSimple = $this->getInclude($request);
        $include = $this->getInclude($request,Shipment::class);
        $parametros = $this->getParametros($request);

        $user = $request->user();
        $shipment = Shipment::findOrFail( (int) $id);

        if ($include) {
          $shipment->load($include);
        }

        return $this->getJsonApiResponse($shipment,$this->getInclude($request));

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
        $include = $this->getInclude($request,Shipment::class);
        $userRquest = $request->user();

        $shipment = Shipment::find($id);
        
        $shipment->type = $attributes['type']; 
        $shipment->title = $attributes['title']; 
        $shipment->start_issue_date = $attributes['start_issue_date']; 
        $shipment->final_issue_date = $attributes['final_issue_date'];
        $shipment->our_initial_number = $attributes['our_initial_number']; 
        $shipment->our_final_number = $attributes['our_final_number']; 
        $shipment->batch = $attributes['batch']; 
        $shipment->module = $attributes['module']; 
        $shipment->reference = $attributes['reference']; 
        $shipment->sequential = $attributes['sequential'];
        $shipment->account_id = $relacionamentos['account']['data']['id']; 
        if ($attributes['start_due_date']) {
          $shipment->start_due_date = $attributes['start_due_date']; 
        }
        if ($attributes['final_due_date']) {
          $shipment->final_due_date = $attributes['final_due_date']; 
        } 

        if(!$shipment->save()){
          return $this->invalidOperation("backEnd.erro.shipment.salvar");
        }

        if(isset($relacionamentos["shipmentConections"]['data'])){

          $shipment->load(['shipmentConections']);
          $shipmentConections  = $shipment->shipmentConections->pluck('id')->toArray();
          $shipmentConectionsNovos    = array_column($relacionamentos["shipmentConections"]['data'], 'id');
          $shipmentConectionsExcluidos = array_diff($shipmentConections, $shipmentConectionsNovos);
          $shipmentConectionsExcluidosQuery = ShipmentConect::whereIn('id',$shipmentConectionsExcluidos);
          $shipmentConectionsExclui = $shipmentConectionsExcluidosQuery->get();
          
          foreach ($shipmentConectionsExclui as $shipmentConectionExcluido) {
            $shipmentConectionExcluido->delete();
          }

          foreach ($relacionamentos["shipmentConections"]['data'] as $shipmentConection) {
            if(!$shipmentConection["id"]){
              $ShipmentConect = new ShipmentConect();

              $ShipmentConect->type = $shipmentConection['attributes']['type'];
              $ShipmentConect->shipment_id = $shipment->id;

              if(!$ShipmentConect->save()){
                return $this->invalidOperation("backEnd.erro.shipmentConections.salvar");
              }
            }
          }
        }

        $resultado = Shipment::findOrFail( (int) $shipment->id);

        if ($include) {
            $resultado->load($include);
        }

        return $this->getJsonApiResponse($resultado,$this->getInclude($request));
      } catch (Exception $e) {
        return $this->errorHandle($e,mensagemFinal("cadastrarNota"));
      }
    }

    // public function gerarRemessa($boletos){

    // }

    public function conectVisualizar(Request $request, $id){
      try {
        $includeSimple = $this->getInclude($request);
        $include = $this->getInclude($request,ShipmentConect::class);
        $parametros = $this->getParametros($request);

        $user = $request->user();
        $shipmentConect = ShipmentConect::findOrFail( (int) $id);

        if ($include) {
          $shipmentConect->load($include);
        }

        return $this->getJsonApiResponse($shipmentConect,$include);

      } catch (Exception $e) {
        return $this->errorHandle($e, mensagemFinal("proprioUsuario"));
      }
    }
          
    public function geraRemessa(Request $request){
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

          $remessa = $post->get('remessa');
          $boletos = $post->get('boletos');

          $tickets = Ticket::selectRaw(getCampos(Ticket::class,true))->whereIn("id",$boletos)->get()->load(["associate"]);
          $shipment = Shipment::find($remessa);
          $globalConfigs = GlobalConfigs::first()->load(["account"]);
          
          $sequencial = 1;
          $codigoMovimento = 1;
          $mensagem = "";
          $header = "";
          $returnString = "";
    
          $qntRegistros = 1;
          $qntCobrancaSimples = 0;
          $totalTitulos = 0;
          $dataFormat = "dmY";
          /* CRIA O REGISTRO DE HEADER */

          // 01.0 Banco Código do Banco na Compensação (1 - 3) 3 - Num “085” G001
          $codigoBanco = "085";

          // 02.0 Lote Lote de Serviço (4 - 7) 4 - Num '0000' *G002
          $loteServicoHeader = "0000"; // header com sequencial 0

          // 03.0 Registro Tipo de Registro (8 - 8) 1 - Num '0' *G003
          $tipoRegistro = "0"; // 0 para registro de header

          // 04.0 CNAB Uso Exclusivo FEBRABAN / CNAB (9 17) 9 - Alfa Brancos G004
          $CnabUsoExclusivoFebraban = '         ';

          // 05.0 Tipo de Inscrição da Empresa (18 - 18) 1 - Num *G005
          // '1' = CPF
          // '2' = CGC / CNPJ

          $tipoInscricao = "2";

          
          // 06.0 Número de Inscrição da Empresa (19 - 32) 14 - Num *G006
          $numeroInscricao = str_replace([".","/"], "" ,$globalConfigs->cnpj);
          // print_r($globalConfigs);
          // 07.0 Código do Convênio na Cooperativa (33 - 52) 20 - Alfa *G007
          $convenio = $globalConfigs->account->convention;

          // 08.0 Código Agência da sede da Cooperativa (53 - 57) 5 - Num *G008
          $codigoAgencia = $globalConfigs->account->agency;

          // 09.0 DV Dígito Verificador da Agência (58 - 58) 1 - Alfa *G009
          // Código adotado pelo responsável pela conta corrente, para verificação da autenticidade do
          // Número da Conta Corrente.
          // Para os Bancos que se utilizam de duas posições para o Dígito Verificador do Número da
          // Conta Corrente, preencher este campo com a 1ª posição deste dígito.
          // Exemplo :
          //   Número C/C = 45981-36
          //   Neste caso  Dígito Verificador da Conta = 3
          $digitoVerificadorAgencia = $this->CalcDV11($globalConfigs->account->agency);

          // 10.0 Número da Conta Corrente (59 - 70) 12 - Num *G010
          $contaCorrente = $globalConfigs->account->beneficiary_code;

          // 11.0 DV Dígito Verificador da Conta (71 - 71) 1 - Alfa *G011

          if (strpos($globalConfigs->account->beneficiary_code,"-") !== false) {
            $contaCorrenteExploded = explode("-", $globalConfigs->account->beneficiary_code);

            $contaCorrente = $contaCorrenteExploded[0];
            $digitoContaCorrente = $contaCorrenteExploded[1];

          } else {
            $digitoContaCorrente = $this->CalcDV11($contaCorrente);
          }

          // 12.0 DV Dígito Verificador da Ag/Conta (72 - 72) 1 - Alfa Branco *G012
          $digitoAgencia = " "; // ?? branco

          // 13.0 Nome da Empresa (73 - 102) 30 - Alfa G013
          $nomeEmpresa = 'REALVALE ASSOCIACAO';

          // 14.0 Nome da Cooperativa (103 - 132) 30 - Alfa G014
          $nomeCooperativa = "AILOS";

          // 15.0 CNAB Uso Exclusivo FEBRABAN / CNAB (133 - 142) 10 - Alfa Brancos G004
          $CnabUsoExclusivoFebrabanCnab = '          ';
          
          // 16.0 Código Remessa / Retorno (143 - 143) 1 - Num G015
          // '1' = Remessa (Cooperado  Cooperativa)
          // '2' = Retorno (Cooperativa  Cooperado)
          $codigoRemessa = "1";

          // 17.0 Data de Geração Data de Geração do Arquivo (144 - 151) 8 - Num G016
          $dataGeracao = date($dataFormat);

          // 18.0 Hora de Geração Hora de Geração do Arquivo (152 - 157) 6 - Num G017
          $horaGeracao = date("His");

          // 19.0 Sequência (NSA) Número Sequencial do Arquivo (158 - 163) 6 - Num *G018
          $sequencialArquivo = $shipment->id;

          // 20.0 No da Versão do Layout do Arquivo (164 - 166) 3 - Num '087' *G019
          $versaoLayout = "087";

          // 21.0 Densidade de Gravação do Arquivo (167 - 171) 5 - Num G020
          $densidadeGravacao = "00000";

          // 22.0 Reservado p/ Cooperativa Para Uso Reservado da Coop. (172 - 191) 20 - Alfa G021
          $usoCop = "                    ";

          // 23.0 Reservado Empresa Para Uso Reservado da Empresa (192 - 211) 20 - Alfa G022
          $usoEmpresa = "                    ";

          // 24.0 CNAB Uso Exclusivo FEBRABAN / CNAB (212 - 240) 29 - Alfa Brancos G004
          $usoFebraban = "                             ";

          $camposHeader = [
            // 01.0 Banco Código do Banco na Compensação (1 - 3) 3 - Num “085” G001
            "(1 - 3)" => limit_num($codigoBanco,3),
            // 02.0 Lote Lote de Serviço (4 - 7) 4 - Num '0000' *G002
            "(4 - 7)" => limit_num($loteServicoHeader,4),
            // 03.0 Registro Tipo de Registro (8 - 8) 1 - Num '0' *G003
            "(8 - 8)" => limit_num($tipoRegistro,1),
            // 04.0 CNAB Uso Exclusivo FEBRABAN / CNAB (9 - 17) 9 - Alfa Brancos G004
            "(9 - 17)" => $CnabUsoExclusivoFebraban,
            // 05.0 Tipo de Inscrição da Empresa (18 - 18) 1 - Num *G005
            "(18 - 18)" => limit_num($tipoInscricao,1),
            // 06.0 Número de Inscrição da Empresa (19 - 32) 15 - Num *G006
            "(19 - 32)" => limit_num($numeroInscricao,14),
            // 07.0 Código do Convênio na Cooperativa (33 - 52) 20 - Alfa *G007
            "(33 - 52)" => limit_alfa($convenio,20),
            // 08.0 Código Agência da sede da Cooperativa (53 - 57) 5 - Num *G008
            "(53 - 57)" => limit_num($codigoAgencia,5),
            // 09.0 DV Dígito Verificador da Agência (58 - 58) 1 - Alfa *G009
            "(58 - 58)" => limit_alfa($digitoVerificadorAgencia,1),
            // 10.0 Número da Conta Corrente (59 - 70) 12 - Num *G010
            "(59 - 70)" => limit_num($contaCorrente,12),
            // 11.0 DV Dígito Verificador da Conta (71 - 71) 1 - Alfa *G011
            "(71 - 71)" => limit_alfa($digitoContaCorrente,1),
            // 12.0 DV Dígito Verificador da Ag/Conta (72 - 72) 1 - Alfa Branco *G012
            "(72 - 72)" => $this->brancos(1),
            // 13.0 Nome da Empresa (73 - 102) 30 - Alfa G013
            "(73 - 102)" => limit_alfa($nomeEmpresa,30),
            // 14.0 Nome da Cooperativa (103 - 132) 30 - Alfa G014
            "(103 - 132)" => limit_alfa($nomeCooperativa,30),
            // 15.0 CNAB Uso Exclusivo FEBRABAN / CNAB (133 - 142) 10 - Alfa Brancos G004
            "(133 - 142)" => $this->brancos(10),
            // 16.0 Código Remessa / Retorno (143 - 143) 1 - Num G015
            "(143 - 143)" => limit_num($codigoRemessa,1),
            // 17.0 Data de Geração Data de Geração do Arquivo (144 - 151) 8 - Num G016
            "(144 - 151)" => limit_num($dataGeracao,8),
            // 18.0 Hora de Geração Hora de Geração do Arquivo (152 - 157) 6 - Num G017
            "(152 - 157)" => limit_num($horaGeracao,6),
            // 19.0 Sequência (NSA) Número Sequencial do Arquivo (158 - 163) 6 - Num *G018
            "(158 - 163)" => limit_num($sequencialArquivo,6),
            // 20.0 No da Versão do Layout do Arquivo (164 - 166) 3 - Num '087' *G019
            "(164 - 166)" => limit_num($versaoLayout,3),
            // 21.0 Densidade de Gravação do Arquivo (167 - 171) 5 - Num G020
            "(167 - 171)" => limit_num($densidadeGravacao,5),
            // 22.0 Reservado p/ Cooperativa Para Uso Reservado da Coop. (172 - 191) 20 - Alfa G021
            "(172 - 191)" => limit_alfa($usoCop,20),
            // 23.0 Reservado Empresa Para Uso Reservado da Empresa (192 - 211) 20 - Alfa G022
            "(192 - 211)" => limit_alfa($usoEmpresa,20),
            // 24.0 CNAB Uso Exclusivo FEBRABAN / CNAB (212 - 240) 29 - Alfa Brancos G004
            "(212 - 240)" => limit_alfa($usoFebraban,29),
            "\n"
          ];
          $sequencial++;
          foreach ($camposHeader as $c) {
            $header .= $c;
          }
    
          $returnString .= $header;
          /* Registro Header do lote */
          $headerLote = "";
          
          $camposHeaderLote = [
            // 01.1 Banco Código do Banco na Compensação (1 - 3) 3 - Num ‘085’ G001
            "(1 - 3)" => limit_num($codigoBanco, 3 ),
            // 02.1 Lote Lote de Serviço (4 - 7) 4 - Num *G002
            "(4 - 7)" => limit_num($sequencial , 4 ),
            // 03.1 Tipo de Registro (8 - 8) 1 - Num '1' *G003
            "(8 - 8)" => limit_num(1 , 1 ),
            // 04.1 Tipo de Operação (9 - 9) 1 - Alfa R *G028
            "(9 - 9)" => limit_alfa("R" , 1 ),
            // 05.1 Serviço Tipo de Serviço (10 - 11) 2 - Num '01' *G025
            "(10 - 11)" => limit_num(1 , 2 ),
            // 06.1 CNAB Uso Exclusivo FEBRABAN/CNAB (12 - 13) 2 - Alfa Brancos G004
            "(12 - 13)" => $this->brancos(2),
            // 07.1 Layout do Lote Nº da Versão do Layout do Lote (14 - 16) 3 - Num '045' *G030
            "(14 - 16)" => limit_num(45 , 3 ),
            // 08.1 CNAB Uso Exclusivo FEBRABAN/CNAB (17 - 17) 1 - Alfa Brancos G004
            "(17 - 17)" => $this->brancos(1),
            // 09.1 Tipo de Inscrição da Empresa (18 - 18) 1 - Num *G005
            "(18 - 18)" => limit_num($tipoInscricao,1),
            // 10.1 Número Nº de Inscrição da Empresa (19 - 33) 15 - Num *G006
            "(19 - 33)" => limit_num($numeroInscricao,15),
            // 11.1 Convênio Código do Convênio na Cooperativa (34 - 53) 20 - Alfa *G007
            "(34 - 53)" => limit_alfa($convenio,20),
            // 12.1 C/C Código Agência da sede da Cooperativa (54 - 58) 5 - Num *G008
            "(54 - 58)" => limit_num($codigoAgencia,5),
            // 13.1 DV Dígito Verificador da Agência (59 - 59) 1 - Alfa *G009
            "(59 - 59)" => limit_alfa($digitoVerificadorAgencia,1),
            // 14.1 Conta Número Número da Conta Corrente (60 - 71) 12 - Num *G010
            "(60 - 71)" => limit_num($contaCorrente,12),
            // 15.1 DV Dígito Verificador da Conta (72 - 72) 1 - Alfa *G011
            "(72 - 72)" => limit_alfa($digitoContaCorrente,1),
            // 16.1 DV Dígito Verificador da Ag/Conta (73 - 73) 1 - Alfa Branco *G012
            "(73 - 73)" => $this->brancos(1),
            // 17.1 Nome Nome da Empresa (74 - 103) 30 - Alfa G013
            "(74 - 103)" => limit_alfa($nomeEmpresa,30),
            // 18.1 Informação 1 Mensagem 1 (104 - 143) 40 - Alfa Brancos C073
            // "(104 - 143)" => $this->brancos(40),
            "(104 - 143)" => "Pagavel preferencialmente nas cooperativ",
            // 19.1 Informação 2 Mensagem 2 (144 - 183) 40 - Alfa Brancos C073
            // "(144 - 183)" => $this->brancos(40),
            "(144 - 183)" => "as do sistema Ailos. Apos vencimento, pa",
            // 20.1 Controle da Cobrança Nº Rem./Ret. Número Remessa/Retorno (184 - 191) 8 - Num G079
            "(184 - 191)" => limit_num($sequencialArquivo , 8 ),
            // 21.1 Dt. Gravação Data de Gravação Remessa/Retorno (192 - 199) 6 - Num G068
            "(192 - 199)" => limit_num($dataGeracao , 8 ),
            // 22.1 Data do Crédito Data do Crédito (200 - 207) 8 - Num C003
            "(200 - 207)" => limit_num(0 , 8 ),
            // 23.1 CNAB Uso Exclusivo FEBRABAN/CNAB (208 - 240) 33 - Alfa Brancos G004
            "(208 - 240)" => $this->brancos(33),
            "\n"
          ];
          $sequencial++;

          // concatena as informações na posião correta
          foreach ($camposHeaderLote as $c) {
            $headerLote .= $c;
          }
    
          $returnString .= $headerLote;

          foreach ($tickets as $ticket) {
            $qntCobrancaSimples++;
            $totalTitulos += $ticket->value;
            $vencido = $ticket->due_date;
            $nossoNumero = $ticket->our_number;
            $linhaDigitavel = $ticket->digitable_line;
            $numeroBoleto = (int) $ticket->document_number;
            $valorNominalBoleto = (string) ((float) $ticket->value ) * 100;
            // $desconto = ((float) $boleto->desconto || (float) $boleto->desconto_outro) * 100 ;
            // $realizaDesconto = $desconto ? 1 : 0 ;
            $destinatario = $ticket->associate;
            if (strlen($destinatario->document) == 11) {
                $tipoInscricaoSacado = "01";
                $documentoSacado = str_pad(substr(str_replace([".","/"], "", $destinatario->document ), 0,14), 14, "0", STR_PAD_LEFT);
            } else if (strlen($destinatario->document) == 14) {
                $tipoInscricaoSacado = "02";
                $documentoSacado = str_pad(substr(str_replace([".","/"], "", $destinatario->document ), 0,14), 14, "0", STR_PAD_LEFT);
            }
            
            $endereco = $destinatario->address;
            $cepSacado = str_replace(".", "", $endereco->cep );
            $cepSacadoSufixo = substr($cepSacado, 5,8);
            $cepSacado = substr($endereco->cep,0,5);
            
            $enderecoSacado = trim(remove_acento($endereco->address)) . " N " . $endereco->number;
            $bairroSacado = remove_acento($endereco->district);
            $cidadeSacado = remove_acento($endereco->city->name);
            $ufCidadeSacado = remove_acento($endereco->state->UF);
            $nossoNumero = $ticket->nosso_numero;
            $linhaDigitavel = $ticket->linha_digitavel;
            $codigoJurosMora = 1; // mensal
            $especieTitulo = "02" ;
            $dataLimiteJurosMora = date($dataFormat,strtotime("+1 day",strtotime($ticket->vencimento)));
            $jurosMoraDia = 4;
            $codigoDesconto = 0;
            $dataDesconto = 0;
            $desconto = 0;
            $codigoProceder = 3;
            $diasProceder = '00';
            $diasDevolucao = '030';
            $loteServico = '0001';
            $codigoMulta = '2';
            $dataMulta = '0';
            $percentualMulta = '200';
    
            $trailerLote = "";
            $segmentoP = "";
            $segmentoQ = "";
            $segmentoR = "";
            $segmentoS = "";
            $segmentoY = "";
            
            // constituição do arquivo é realizadoa por parte opcional e obrigatorioa

            /* segmento P (Obrigatório) */

            // 09.3P Dígito Verificador da Agência (23 - 23) 1 - Alfa *G009
            // '1' = Cooperativa Emite
            // '2' = Cooperado Emite

            $camposSegmentoP = [
              // 01.3P Código do Banco na Compensação (1 - 3) 3 - Num “085” G001
              "(1 - 3)" => limit_num($codigoBanco, 3 ),
              // 02.3P Lote de Serviço (4 - 7) 4 - Num *G002
              "(4 - 7)" => limit_num($loteServico, 4 ),
              // 03.3P Registro Tipo de Registro (8 - 8) 1 - Num '3' *G003
              "(8 - 8)" => limit_num(3, 1 ),
              // 04.3P Nº Sequencial do Registro no Lote (9 - 13) 5 - Num *G038
              "(9 - 13)" => limit_num($sequencial, 5 ),
              // 05.3P Cód. Segmento do Registro Detalhe (14 - 14) 1 - Alfa 'P' *G039
              "(14 - 14)" => limit_alfa("P", 1 ),
              // 06.3P Uso Exclusivo FEBRABAN/CNAB (15 - 15) 1 - Alfa Brancos G004
              "(15 - 15)" => $this->brancos(1),
              // 07.3P Código de Movimento Remessa (16 - 17) 2 - Num *C004
              "(16 - 17)" => limit_num($codigoMovimento, 2 ),
              // 08.3P Agência Mantenedora da Conta (18 - 22) 5 - Num *G008
              "(18 - 22)" => limit_num($codigoAgencia, 5 ),
              // 09.3P Dígito Verificador da Agência (23 - 23) 1 - Alfa *G009
              "(23 - 23)" => limit_alfa($digitoVerificadorAgencia, 1 ),
              // 10.3P Número da Conta Corrente (24 - 35) 12 - Num *G010
              "(24 - 35)" => limit_num($contaCorrente, 12 ),
              // 11.3P DV Dígito Verificador da Conta (36 - 36) 1 - Alfa *G011
              "(36 - 36)" => limit_alfa($digitoContaCorrente, 1 ),
              // 12.3P DV Dígito Verificador da Ag/Conta (37 - 37) 1 - Alfa Branco *G012
              "(37 - 37)" => limit_alfa($digitoAgencia, 1 ),
              // 13.3P Nosso Número / Identificação do Título na Cooperativa (38 - 57) 20 - Alfa *G069
              "(38 - 57)" => limit_alfa($nossoNumero, 20 ),
              // 14.3P Código da Carteira (58 - 58) 1 - Num 1 *C006
              "(58 - 58)" => limit_num(1, 1 ),
              // 15.3P Forma de Cadastr. do Título no Banco (59 - 59) 1 - Num 1 *C007
              "(59 - 59)" => limit_num(1, 1 ),
              // 16.3P Tipo de Documento (60 - 60) 1 - Alfa 1 C008
              "(60 - 60)" => limit_alfa("1", 1 ),
              // 17.3P Identificação da Emissão do Boleto (61 - 61) 1 - Num *C009
              "(61 - 61)" => limit_num(2, 1 ),
              // 18.3P Identificação da Distribuição (62 - 62) 1 - Alfa C010
              "(62 - 62)" => limit_alfa("2", 1 ),
              // 19.3P Número do Documento de Cobrança (63 - 77) 15 - Alfa *C011
              "(63 - 77)" => limit_num($numeroBoleto, 15 ),
              // 20.3P Data de Vencimento do Título (78 - 85) 8 - Num *C012
              "(78 - 85)" => limit_num(date($dataFormat,strtotime($ticket->vencimento)), 8 ),
              // 21.3P Valor do Título Valor Nominal do Título (86 - 100) 15 2 - Num *G070
              "(86 - 100)" => limit_num($valorNominalBoleto, 15 ),
              // 22.3P Ag. Cobradora/Agência Encarregada da Cobrança (101 - 105) 5 - Num *C014
              // "(101 - 105)" => limit_num($codigoAgencia,5),
              "(101 - 105)" => limit_num("00000",5),
              // 23.3P DV Dígito Verificador da Agência (106 - 106) 1 - Alfa *G009
              "(106 - 106)" => " ",
              // "(106 - 106)" => limit_alfa($digitoVerificadorAgencia, 1 ),
              // 24.3P Espécie do Título (107 - 108) 2 - Num *C015
              "(107 - 108)" => limit_num($especieTitulo, 2 ),
              // 25.3P Identific. de Título Aceito/Não Aceito (109 - 109) 1 - Alfa C016
              "(109 - 109)" => limit_alfa("N", 1 ),
              // 26.3P Data Emissão/Doc do Título / Data da Emissão/Documento do Título (110 - 117) 8 - Num G071
              "(110 - 117)" => limit_num(date($dataFormat,strtotime($ticket->data_emissao)), 8 ),
              // 27.3P Cód. Juros Mora Código do Juros de Mora (118 - 118) 1 - Num *C018
              "(118 - 118)" => limit_num($codigoJurosMora, 1 ),
              // 28.3P Data Juros Mora Data do Juros de Mora (119 - 126) 8 - Num *C019
              "(119 - 126)" => limit_num($dataLimiteJurosMora, 8 ),
              // 29.3P Juros Mora Juros de Mora por Dia/Taxa (127 - 141) 15 2 - Num C020
              "(127 - 141)" => limit_num($jurosMoraDia, 15 ),
              // 30.3P Código do Desconto 1 (142 - 142) 1 - Num *C021
              "(142 - 142)" => limit_num($codigoDesconto, 1 ),
              // 31.3P Data Desc. 1 Data do Desconto 1 (143 - 150) 8 - Num C022
              "(143 - 150)" => limit_num($dataDesconto, 8 ),
              // 32.3P Valor/Percentual a ser Concedido 151 (151 - 165) 15 - Num C023
              "(151 - 165)" => limit_num($desconto, 15 ),
              // 33.3P Valor do IOF a ser Recolhido 166 (166 - 180) 15 - Num C024
              "(166 - 180)" => limit_num(0, 15 ), // não informa?
              // 34.3P Valor do Abatimento (181 - 195) 15 - Num G045
              "(181 - 195)" => limit_num(0, 15 ), // não informa?
              // 35.3P Identificação do Título na Empresa (196 - 220) 25 - Alfa G072
              "(196 - 220)" => limit_alfa($globalConfigs->titulo_empresa, 25 ), // não informa?
              // 36.3P Código para Negativação via Serasa (221 - 221) 1 - Num C026
              "(221 - 221)" => limit_num($codigoProceder, 1 ),
              // 37.3P Prazo p/ Protesto (5 a 15 dias // Corridos) Número de Dias para Negativação (222 - 223) 2 - Num C027
              "(222 - 223)" => limit_num($diasProceder, 2 ),
              // 38.3P Código para Baixa/Devolução (224 - 224) 1 - Num C028
              "(224 - 224)" => limit_num(!$codigoProceder ? 1 : 2 , 1 ),
              // 39.3P Prazo p/ Baixa/Devolução Número de Dias para Baixa/Devolução (225 - 227) 3 - Alfa Brancos C029
              "(225 - 227)" => limit_num($diasDevolucao , 3 ),
              // 40.3P Código da Moeda (228 - 229) 2 - Num *G065
              "(228 - 229)" => limit_num(9, 2 ),
              // 41.3P Número do Contrato Nº do Contrato da Operação de Créd. (230 - 239) 10 - Num C030
              "(230 - 239)" => limit_num(0, 10 ),
              // 42.3P Uso livre banco/empresa Uso livre banco/empresa ou autorização de pagamento parcial (240 - 240) 1 - Alfa C078
              "(240 - 240)" => limit_alfa("", 1 ),
              "\n"
            ];
            $sequencial ++;
            $qntRegistros++;

            foreach ($camposSegmentoP as $c) {
              $segmentoP .= $c;
            }
    
            $returnString .= $segmentoP;

            $camposSegmentoQ = [
              // 01.3Q Código do Banco na Compensação (1 - 3) 3 - Num “085” G001
              "(1 - 3)" => limit_num($codigoBanco, 3 ),
              // 02.3Q Lote de Serviço (4 - 7) 4 - Num *G002
              "(4 - 7)" => limit_num($loteServico, 4 ),
              // 03.3Q Tipo de Registro (8 - 8) 1 - Num ‘3’ *G003
              "(8 - 8)" => limit_num(3, 1 ),
              // 04.3Q Nº Sequencial do Registro no Lote (9 - 13) 5 - Num *G038
              "(9 - 13)" => limit_num($sequencial, 5 ),
              // 05.3Q Segmento Cód. Segmento do Registro Detalhe (14 - 14) 1 - Alfa ‘Q’ *G039
              "(14 - 14)" => limit_alfa("Q", 1 ),
              // 06.3Q CNAB Uso Exclusivo FEBRABAN/CNAB (15 - 15) 1 - Alfa Branco G004
              "(15 - 15)" => $this->brancos(1),
              // 07.3Q Cód. Mov. Código de Movimento Remessa (16 - 17) 2 - Num *C004
              "(16 - 17)" => limit_num($codigoMovimento, 2 ),
              // 08.3Q Tipo de Inscrição (18 - 18) 1 - Num *G005
              "(18 - 18)" => limit_num($tipoInscricaoSacado, 1 ),
              // 09.3Q Número de Inscrição (19 - 33) 15 - Num *G006
              "(19 - 33)" => limit_num($documentoSacado, 15 ),
              // 10.3Q Nome (34 - 73) 40 - Alfa G013
              "(34 - 73)" => limit_alfa($destinatario->name, 40 ),
              // 11.3Q Endereço (74 - 113) 40 - Alfa G032
              "(74 - 113)" => limit_alfa($enderecoSacado, 40 ),
              // 12.3Q Bairro (114 - 128) 15 - Alfa G032
              "(114 - 128)" => limit_alfa($bairroSacado, 15 ),
              // 13.3Q CEP (129 - 133) 5 - Num G034
              "(129 - 133)" => limit_num($cepSacado, 5 ),
              // 14.3Q Sufixo do CEP (134 - 136) 3 - Num G035
              "(134 - 136)" => limit_num($cepSacadoSufixo, 3 ), // corrigir
              // 15.3Q Cidade (137 - 151) 15 - Alfa G033
              "(137 - 151)" => limit_alfa($cidadeSacado, 15 ),
              // 16.3Q UF Unidade da Federação (152 - 153) 2 - Alfa G036
              "(152 - 153)" => limit_alfa($ufCidadeSacado, 2 ),
              // 17.3Q Tipo de Inscrição (154 - 154) 1 - Num Zero *G005
              "(154 - 154)" => limit_num(0, 1 ),
              // 18.3Q Número de Inscrição (155 - 169) 15 - Num Zeros *G006
              "(155 - 169)" => limit_num(0, 15 ),
              // 19.3Q Nome do Sacador/Avalista (170 - 209) 40 - Alfa Brancos G013
              "(170 - 209)" => limit_alfa("", 40 ),
              // 20.3Q Banco Correspondente | Cód. Bco. Corresp. na Compensação (210 - 212) 3 - Num Zeros *C031
              "(210 - 212)" => limit_num(0, 3 ),
              // 21.3Q Nosso Núm. Bco. Correpondente | Nosso Nº no Banco Correspondente (213 - 232) 20 - Alfa Brancos *C032
              "(213 - 232)" => limit_alfa("", 20 ),
              // 22.3Q CNAB | Uso Exclusivo FEBRABAN/CNAB (233 - 240) 8 - Alfa Brancos G004
              "(233 - 240)" => limit_alfa("", 8 ),
              "\n"
            ];

            $sequencial++;
            $qntRegistros++;
                
            foreach ($camposSegmentoQ as $c) {
              $segmentoQ .= $c;
            }

            $returnString .= $segmentoQ;

            $camposSegmentoR = [
              // 01.3R Banco Código do Banco na Compensação (1 - 3) 3 - Num “085” G001
              "(1 - 3) 3 " => limit_num($codigoBanco,3),
              // 02.3R Lote Lote de Serviço (4 - 7) 4 - Num *G002
              "(4 - 7) 4 " => limit_num($loteServico,4),
              // 03.3R Registro Tipo de Registro (8 - 8) 1 - Num ‘3’ *G003
              "(8 - 8) 1 " => limit_num(3,1),
              // 04.3R Nº do Registro | Nº Sequencial do Registro no Lote (9 - 13) 5 - Num *G038
              "(9 - 13) 5 " => limit_num($sequencial,5),
              // 05.3R Segmento Cód. Segmento do Registro Detalhe (14 - 14) 1 - Alfa ‘R’ *G039
              "(14 - 14) 1 " => limit_alfa("R",1),
              // 06.3R CNAB Uso Exclusivo FEBRABAN/CNAB (15 - 15) 1 - Alfa Brancos G004
              "(15 - 15) 1 " => limit_alfa("",1),
              // 07.3R Cód. Mov. Código de Movimento Remessa (16 - 17) 2 - Num *C004
              "(16 - 17) 2 " => limit_num($codigoMovimento,2),
              // 08.3R Cód. Desc. 2 Código do Desconto 2 (18 - 18) 1 - Num *C021
              "(18 - 18) 1 " => limit_num(0,1),
              // 09.3R Data Desc. 2 Data do Desconto 2 (19 - 26) 8 - Num C022
              "(19 - 26) 8 " => limit_num(0,8),
              // 10.3R Desconto 2 Valor/Percentual a ser concedido (27 - 41) 15 2 Num C023
              "(27 - 41) 15 " => limit_num(0,15),
              // 11.3R Cód. Desc. 3 Código do Desconto 3 (42 - 42) 1 - Num *C021
              "(42 - 42) 1 " => limit_num(0,1),
              // 12.3R Data Desc. 3 Data do Desconto 3 (43 - 50) 8 - Num C022
              "(43 - 50) 8 " => limit_num(0,8),
              // 13.3R Desconto 3 Valor/Percentual a Ser Concedido (51 - 65) 15 2 Num C023
              "(51 - 65) 15 " => limit_num(0,15),
              // 14.3R Cód. Multa Código da Multa (66 - 66) 1 - Alfa G073
              "(66 - 66) 1 " => limit_alfa($codigoMulta,1),
              // 15.3R Data da Multa Data da Multa (67 - 74) 8 - Num G074
              "(67 - 74) 8 " => limit_num($dataMulta,8),
              // 16.3R Multa Valor/Percentual a Ser Aplicado (75 - 89) 15- 2 Num G075
              "(75 - 89) 15 " => limit_num($percentualMulta,15),
              // 17.3R Informação ao Sacado Informação ao Sacado (90 - 99) 10 - Alfa *C036
              "(90 - 99) 10 " => limit_alfa("",10),
              // 18.3R Informação 3 Mensagem 3 (100 - 139) 40 - Alfa *C037
              "(100 - 139) 40 " => limit_alfa("",40),
              // 19.3R Informação 4 Mensagem 4 (140 - 179) 40 - Alfa *C037
              "(140 - 179) 40 " => limit_alfa("",40),
              // 20.3R CNAB Uso Exclusivo FEBRABAN/CNAB (180 - 199) 20 - Alfa Brancos G004
              "(180 - 199) 20 " => limit_alfa("",20),
              // 21.3R Cod. Ocor. Sacado Cód. Ocor. do Sacado (200 - 207) 8 - Num *C038
              "(200 - 207) 8 " => limit_num("",8),
              // 22.3R Banco Cód. do Banco na Conta do Débito (208 - 210) 3 - Num G001
              "(208 - 210) 3 " => limit_num("",3),
              // 23.3R Código da Agência do Débito (211 - 215) 5 - Num *G008
              "(211 - 215) 5 " => limit_num("",5),
              // 24.3R. Dígito Verificador da Agência (216 - 216) 1 - Alfa *G009
              "(216 - 216) 1 " => limit_alfa("",1),
              // 25.3R Conta Corrente para Débito (217 - 228) 12 - Num *G010
              "(217 - 228) 12 " => limit_num("",12),
              // 26.3R Dígito Verificador da Conta (229 - 229) 1 - Alfa *G011
              "(229 - 229) 1 " => limit_alfa("",1),
              // 27.3R DV Dígito Verificador Ag/Conta (230 - 230) 1 - Alfa *G012
              "(230 - 230) 1 " => limit_alfa("",1),
              // 28.3R Ident. da Emissão do Aviso Déb. Aviso para Débito Automático (231 - 231) 1 - Num *C039
              "(231 - 231) 1 " => limit_num("",1),
              // 29.3R CNAB Uso Exclusivo FEBRABAN/CNAB (232 - 240) 9 - Alfa Brancos G004
              "(232 - 240) 9 " => limit_alfa("",9),
              "\n"
            ];

            $sequencial++;
            $qntRegistros++;
                
            foreach ($camposSegmentoR as $c) {
              $segmentoR .= $c;
            }
  
            $returnString .= $segmentoR;

          }

          $seguimentosTrailerLote = "";
          $totalTitulos *= 100;
    
          $camposTrailerLote = [
            // 01.5 Banco na Compensação (1 - 3) 3 - Num ‘085’ G001
            "(1 - 3)" => limit_num($codigoBanco,3),
            // 02.5 Lote Lote de Serviço (4 - 7) 4 - Num *G002
            "(4 - 7)" => limit_num($loteServico,4),
            // 03.5 Registro Tipo de Registro (8 - 8) 1 - Num ‘5’ *G003
            "(8 - 8)" => limit_num(5,1),
            // 04.5 CNAB Uso Exclusivo FEBRABAN/CNAB (9 - 17) 9 - Alfa Brancos G004
            "(9 - 17)" => limit_alfa("",9),
            // 05.5 Qtde de Registros Quantidade de Registros no Lote (18 - 23) 6 - Num *G057
            "(18 - 23)" => limit_num($qntRegistros,6), // vai
            // 06.5 Totalização da Cobrança Simples Quantidade de Títulos em Cobrança (24 - 29) 6 - Num *C070
            "(24 - 29)" => limit_num($qntCobrancaSimples,6), // vai
            // 07.5 Valor Total dos Títulos em Carteiras (30 - 46) - 15 2 - Num *C071
            "(30 - 46)" => limit_num($totalTitulos,17), // vai
            // 08.5 Quantidade de Títulos em Cobrança (47 - 52) 6 - Num *C070
            "(47 - 52)" => limit_num(0,6),
            // 09.5 Valor Total dos Títulos em Carteiras (53 - 69) 2 - Num *C071
            "(53 - 69)" => limit_num(0,17),
            // 10.5 Quantidade de Títulos em Cobrança (70 - 75) 6 - Num *C070
            "(70 - 75)" => limit_num(0,6),
            // 11.5 Quantidade de Títulos em Carteiras (76 - 92) 22 2 - Num *C071
            "(76 - 92)" => limit_num(0,17),
            // 12.5 Quantidade de Títulos em Cobrança (93 - 98) 6 - Num *C070
            "(93 - 98)" => limit_num(0,6),
            // 13.5 Valor Total dos Títulos em Carteiras (99 - 115) 16 2 - Num *C071
            "(99 - 115)" => limit_num(0,17),
            // 14.5 N. do Aviso Número do Aviso de Lançamento (116 - 123) 8 - Alfa *C072
            "(116 - 123)" => limit_alfa("",8),
            // 15.5 CNAB Uso Exclusivo FEBRABAN/CNAB (124 - 240) 117 - Alfa Brancos G004
            "(124 - 240)" => limit_alfa("",117),
            "\n"
          ];
          $sequencial++;

          foreach ($camposTrailerLote as $c) {
            $seguimentosTrailerLote .= $c;
          }
    
          $returnString .= $seguimentosTrailerLote;

          $seguimentosTrailer = "";

          $camposTrailer = [
            // 01.9 Código do Banco na Compensação (1 - 3) 3 - Num ‘085’ G001
            "(1 - 3)" => limit_num($codigoBanco,3),
            // 02.9 Lote Lote de Serviço (4 - 7) 4 - Num '9999' *G002
            "(4 - 7)" => limit_num(9999,4),
            // 03.9 Registro Tipo de Registro (8 - 8) 1 - Num '9' *G003
            "(8 - 8)" => limit_num(9,1),
            // 04.9 CNAB Uso Exclusivo FEBRABAN/CNAB (9 - 17) 9 - Alfa Brancos G004
            "(9 - 17)" => limit_alfa("",9),
            // 05.9 Qtde. de Lotes Quantidade de Lotes do Arquivo (18 - 23) 6 - Num G049
            "(18 - 23)" => limit_num(1,6),
            // 06.9 Qtde. de Registros Quantidade de Registros o Arquivo (24 - 29) 6 - Num G056
            "(24 - 29)" => limit_num($sequencial,6),
            // 07.9 Qtde. de Contas Concil. Qtde de Contas p/ Conc. (Lotes) (30 - 35) 6 - Num *G037
            "(30 - 35)" => limit_num(0,6),
            // 08.9 CNAB Uso Exclusivo FEBRABAN/CNAB (36 - 240) 205 - Alfa Brancos G004
            "(36 - 240)" => limit_alfa("",205),
            "\n"
          ];

          $sequencial++;

          // concatena as informações na posião correta
          foreach ($camposTrailer as $c) {
            $seguimentosTrailer .= $c;
          }

          $returnString .= $seguimentosTrailer;

          // $resultado = $ticket->distinct()->get()->load(["associate","vehicle"]);

          // $resultado->string = $returnString;

          return $this->getJsonResponse((object) array("retorno" => $returnString));
      } catch (Exception $e) {
        return $this->errorHandle($e,mensagemFinal("cadastrarNota"));
      }
    }

    public function processaRetornoRemessa(Request $request){
      try {
          $post = $request->json();
          $parametros = $this->getParametros($request);
          $userRquest = $request->user();

          if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'])) {
            throw new Exception("backEnd.erro.user.notPermission");
          }
          
          $globalConfigs = GlobalConfigs::first()->load(["account"]);
          $retornoRemessa = $post->get('retorno');
          
          $valor = substr($retornoRemessa, 402, -402);
          $convenio = $globalConfigs->account->convention;
          for ($i= 0; $i < (((strlen($valor) - 400) / 402) + 1); $i++) { 
            $item = substr($retornoRemessa, 402 + ($i * 402) , -(strlen($valor) + 2) + ($i * 402) );

            $find = Ticket::where('our_number',$nossoNumero)->first();
            if ($find) {
              $indentificacaoBanco = '085';
              $codigoMoeda = '9';
              $nossoNumero = substr($item, 71 , - (strlen($item) - 80));
              $vencimento = substr($item, 146 , - (strlen($item) - 152));
              $valorTitulo = substr($item, 155 , - (strlen($item) - 165));
  
              $vencimentoFormat = $this->stringToDate($vencimento,"Y-m-d");
              $diff = date_diff(date_create('1997-10-07'),date_create($vencimentoFormat));
  
              $linhaDigitavel = '';
  
              $linha1 = $indentificacaoBanco . $codigoMoeda . substr($convenio,0,5);
              $linha1 .= $this->calculaDigitoVerificador($linha1);
  
              $linha2 = substr($convenio,5,5) . limit_num(str_replace('-','',$globalConfigs->account->beneficiary_code),8) . substr($nossoNumero,0,1);
              $linha2 .= $this->calculaDigitoVerificador($linha2);
  
              $linha3 = substr($nossoNumero,1,9) . $globalConfigs->account->wallet;
              $linha3 .= $this->calculaDigitoVerificador($nossoNumero . $globalConfigs->account->wallet);
  
              $linha4 = '';
  
              $linha5 = '';
              $codigoBarras = '';
              $fatorVencimento = $diff->days;
              $NConvenioCooperativa = $convenio;
              $NContaCorrente = limit_num(str_replace('-','',$globalConfigs->account->beneficiary_code),8);
              $codigoCarteira = $globalConfigs->account->wallet;
              $digitoVerificadorBarras = $this->digitoBarras($indentificacaoBanco . $codigoMoeda . $fatorVencimento . $valorTitulo . $NConvenioCooperativa . $NContaCorrente . $nossoNumero . $codigoCarteira);
              
              $codigoBarras =  $indentificacaoBanco . $codigoMoeda . $digitoVerificadorBarras . $fatorVencimento . $valorTitulo . $NConvenioCooperativa . $NContaCorrente . $nossoNumero . $codigoCarteira;
              
              $linha4 = $digitoVerificadorBarras;
              $linha5 = $fatorVencimento . $valorTitulo;
              $linhaDigitavel = substr_replace($linha1, '.', 5,0) . " " . substr_replace($linha2, '.', 5,0) . " " . substr_replace($linha3, '.', 5,0) . " " . $linha4 . " " . $linha5;
  
              $find->digitable_line = $linhaDigitavel;
              $find->code_bar = $codigoBarras;
              $find->status = 'aberto';

              if(!$find->save()){
                return $this->invalidOperation("backEnd.erro.ticket.salvar");
              }
            }
          }

          return $this->getJsonResponse((object) array("retorno" => true));
      } catch (Exception $e) {
        return $this->errorHandle($e,mensagemFinal("cadastrarNota"));
      }
    }

    public function getTicket(Request $request){
      try {
          $post = $request->json();
          $parametros = $this->getParametros($request);
          $userRquest = $request->user();

          if (!($userRquest->pegaPermissoes()['is_administrador'] || $userRquest->pegaPermissoes()['is_funcionario'])) {
            throw new Exception("backEnd.erro.user.notPermission");
          }
          
          $globalConfigs = GlobalConfigs::first()->load(["account"]);
          $retornoRemessa = $post->get('ticket');
          $ticket = Ticket::find($retornoRemessa)->load(["associate","vehicle","associate.address",'associate.address.city','associate.address.city.state']);

          $servicoBoleto = new GeradorBoletoService();
    
          $retorno = (object) [
            'data' => $servicoBoleto->render($ticket)
          ];
    
          return json_encode($retorno);

          


          return $this->getJsonResponse((object) array("retorno" => $returnString));
      } catch (Exception $e) {
        return $this->errorHandle($e,mensagemFinal("cadastrarNota"));
      }
    }


}
