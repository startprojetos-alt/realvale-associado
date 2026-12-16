<?php

namespace App\Services;

// importações de funcionalidades
use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\View;

// importações de request
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Collection;
use Neomerx\JsonApi\Encoder\Encoder;

// importações de serviços
use App\Services\JsonApiRequestService;
use App\Utils\fpdiExtended as newFpdi;
use App\Services\validatorService;

// importações de model
use App\Boleto;
use App\BoletoLayout;
use App\Nota;
use App\Condominio;
use App\Rateio;
use App\Gerador;

class GeradorRelatorioBoletoService
{

    private $loadArray = [
        'taxas' => [
            'rateios',
            "rateios.fonte",
            "rateios.fonte.gerador",
            "rateios.fonte.gerador.rateios"
        ],
        'competencia' => [
            "rateios",
            "rateios.fonte",
            "rateios.fonte.gerador",
            "rateios.fonte.gerador.rateios",
            "rateios.fonte.conta"
        ],
        'comparativo' => [

        ],
        'comparativo_condominio' => [

        ],
    ];

    const LIMITE_LINHAS_RELATORIO = 15;

    const TAG_TAXAS = '{taxas}';
    const TAG_COMPETENCIA = '{competencia}';
    const TAG_COMPARATIVO = '{comparativo}';
    const TAG_BOLETOS_INADIMPLENTES = '{boletos inadimplentes}';
    const TAG_BOLETOS_PAGOS = '{boletos pagos}';
    const TAG_BOLETOS_TODOS = '{boletos todos}';

    const ARRAY_TAGS = [
        self::TAG_TAXAS => "relatorioTaxas",
        self::TAG_COMPETENCIA => "relatorioCompetencia",
        self::TAG_COMPARATIVO => "relatorioComparativo",
        self::TAG_BOLETOS_INADIMPLENTES => "relatorioBoletosInadimplentes",
        self::TAG_BOLETOS_PAGOS => "relatorioBoletosPagos",
        self::TAG_BOLETOS_TODOS => "relatorioBoletos",
    ];

    public function __construct(){

        $this->reset();

    }

    public function reset(){

    }

    public function relatorioTaxas(Condominio $condominio, Boleto $boleto = null,BoletoLayout $layout = null){
        try {

            if ($boleto) {
                $boleto->loadMissing($this->loadArray['taxas']);
            }


            $lista = [];

            if (!$boleto) {
                return "";
            }

            foreach ($boleto->rateios as $rateio) {
                if ($rateio->gerador && $rateio->gerador->tipo == Gerador::TIPO_ORDINARIO) {

                    foreach ($rateio->gerador->fontes as $fonte) {

                        $lista[] = (object) [
                            "descricao" => $fonte->descricao,
                            "valor" => format_money($fonte->valor,'')
                        ];

                    }

                } else {

                    $lista[] = (object) [
                        "descricao" => $rateio->descricao,
                        "valor" => format_money($rateio->valor,'')
                    ];

                }

            }

            $dados = [
                'lista' => $lista,
                'boleto' => $boleto
            ];

            return view("relatorios.taxas",$dados);

        } catch (Exception $e) {
            $this->tratarErro($e);
        }

    }

    public function relatorioCompetencia(Condominio $condominio, Boleto $boleto = null,BoletoLayout $layout = null){
        try {

            if ($boleto) {
                $boleto->loadMissing($this->loadArray['competencia']);
            }

            if (!$boleto || !$boleto->emissao) {
                return '';
            }

            $lista = [];

            foreach ($boleto->rateios as $rateio) {

                $lista[] = (object) [
                    "id" => $rateio->id,
                    "nome_conta" => $rateio->descricao,
                    "rateio_valor" => format_money($rateio->valor,''),
                    "fonte_valor" => $rateio->gerador ? format_money($rateio->gerador->rateios->sum('valor'),'') : null,
                ];

            }

            $dados = [
                "boleto" => $boleto,
                'lista' => $lista
            ];

            return view("relatorios.competencia",$dados);

        } catch (Exception $e) {
            $this->tratarErro($e);
        }
    }

    public function relatorioComparativo(Condominio $condominio, Boleto $boleto = null,BoletoLayout $layout = null){
        try {


            if ($boleto) {
                $boleto->loadMissing($this->loadArray['comparativo']);
            }

            $condominio->loadMissing($this->loadArray['comparativo_condominio']);

            // index é o id da conta
            $lista = [];

            if (!$layout) {
                if (!$condominio->BoletoLayout) {
                    return "";
                }else{
                    $layout = $condominio->BoletoLayout;
                }
            }

            $referencias = [];
            $referencias_date = [];

            $startDate = strtotime("-". $layout->meses_comparativo_anteriores . " month");
            $endDate = strtotime("+". $layout->meses_comparativo_posteriores . " month");
            $startRef = parse_ref(date("m/Y",$startDate));
            $endRef = parse_ref(date("m/Y",$endDate));

            for ($i=$startRef; $i <= $endRef ; $i++) {
                $referencias[] = $i;
                $referencias_date[] = format_ref($i);
            }

            $quantidadeReferencia = count($referencias);
            $contas = [];
            $totalReferencia = [];
            $totalTotal = 0;

            foreach ($referencias as $referencia) {

                if (!isset($totalReferencia[$referencia])) {
                    $totalReferencia[$referencia] = 0;
                }

                // despesas
                // vai gerar um ordinarioFonte para cada conta com uma percela para a referencia

                // verifica se tem alguma parcela para esta conta

                $notasIds = Nota::selectRaw("notas.id")
                ->join('parcelas','notas.id','=','parcelas.nota_id')
                ->where('notas.condominio_id',$condominio->id)
                ->where('parcelas.referencia',$referencia)
                ->get();

                $notas = Nota::whereIn("id",$notasIds->pluck('id')->toArray())
                ->with(['despesas','despesas.conta','parcelas'])
                ->get();

                  // array de agrupamento dos valores das contas a serem pagas daquela referencia.
                  // o index é o id da conta
                  // contem um array

                $parcelasCount = 0;

                foreach ($notas as $nota) {

                  $totalDespesas = $nota->despesas->pluck('valor')->sum();
                  $totalParcelas = $nota->parcelas->pluck('valor')->sum();
                  $totalParcelasAtuais = $nota->parcelas->where('referencia',$referencia)->pluck('valor')->sum();

                  if ($totalParcelasAtuais <= 0) {
                    continue;
                  }

                  foreach ($nota->despesas as $despesa) {

                    if (!isset($contas[$despesa->conta->id])) {

                      $contas[$despesa->conta->id] = array();
                      $contas[$despesa->conta->id]['total'] = 0;
                      $contas[$despesa->conta->id]['codigo'] = 0;

                    }

                    $participacao = $despesa->valor / $totalDespesas;

                    $totalPago = $totalParcelasAtuais * $participacao;

                    $contas[$despesa->conta->id]['nome'] = $despesa->conta->nome;
                    $contas[$despesa->conta->id]['codigo'] = $despesa->conta->codigo;
                    $contas[$despesa->conta->id]['total'] += $totalPago;
                    $totalTotal += $totalPago;
                    if (!isset($contas[$despesa->conta->id][$referencia])) {
                        $contas[$despesa->conta->id][$referencia] = 0;
                    }
                    $contas[$despesa->conta->id][$referencia] += $totalPago;

                    $totalReferencia[$referencia] += $totalPago;

                    unset($totalPago);
                    unset($participacao);

                  }

                  unset($totalDespesas);
                  unset($totalParcelasAtuais);


                }

            }

            $dados = [
                "boleto" => $boleto,
                'lista' => $lista,
                'contas' => $contas,
                'tamanho_coluna_referencia' => 50 / $quantidadeReferencia ,
                'referencias' => $referencias,
                'totalReferencia' => $totalReferencia,
                'totalTotal' => $totalTotal,
                'referencias_date' => $referencias_date,

            ];

            return view("relatorios.comparativo",$dados);

        } catch (Exception $e) {
            $this->tratarErro($e);
        }
    }

    public function relatorioBoletosInadimplentes(Condominio $condominio, Boleto $boleto = null,BoletoLayout $layout = null){
        try {

            if (!$layout) {
                if (!$condominio->BoletoLayout) {
                    return "";
                }else{
                    $layout = $condominio->BoletoLayout;
                }
            }

            $startDate = strtotime("-". $layout->meses_comparativo_anteriores . " month");

            $boletos = $condominio->Boletos()
            ->where('status',Boleto::STATUS_ABERTO)
            ->where('created_at','>=',date('Y-m-d',$startDate))
            ->where('vencimento','<',date('Y-m-d'))
            ->get();

            if (!count($boletos)) {
                return "";
            }

            $lista = [];

            $primeira_data = null;
            $ultima_data = null;
            $total = 0;
            $totalPago = 0;

            foreach ($boletos as $bol) {
                if (!$primeira_data) {
                    $primeira_data = strtotime($bol->vencimento);
                }

                if ($primeira_data > strtotime($bol->vencimento)) {
                    $primeira_data = strtotime($bol->vencimento);
                }

                if (!$ultima_data) {
                    $ultima_data = strtotime($bol->vencimento);
                }

                if ($ultima_data <= strtotime($bol->vencimento)) {
                    $ultima_data = strtotime($bol->vencimento);
                }

                $total += $bol->valor;
                $totalPago += ($bol->pago) ? $bol->pago : 0;

                $lista[] = (object) [
                    "descricao" => $bol->descricao,
                    "valor" => format_money($bol->valor,''),
                    "pago" => format_money($bol->valor_pago,''),
                    "vencimento" => date("d/m/Y",strtotime($bol->vencimento))
                ];

            }

            $dados = [
                'lista' => array_chunk($lista, self::LIMITE_LINHAS_RELATORIO) ? array_chunk($lista, self::LIMITE_LINHAS_RELATORIO)[0] : [],
                'total_linhas' => count($lista),
                'boleto' => $boleto,
                'primeira_data' => date("d/m/Y",$primeira_data),
                'ultima_data' => date("d/m/Y"),
                'total' => $total,
                'totalPago' => $totalPago,
                'modulo' => 'inadimplentes'
            ];

            return view("relatorios.boletos",$dados);

        } catch (Exception $e) {
            $this->tratarErro($e);
        }
    }

    public function relatorioBoletosPagos(Condominio $condominio, Boleto $boleto = null,BoletoLayout $layout = null){
        try {

            if (!$layout) {
                if (!$condominio->BoletoLayout) {
                    return "";
                }else{
                    $layout = $condominio->BoletoLayout;
                }
            }

            $startDate = strtotime("-". $layout->meses_comparativo_anteriores . " month");
            $endDate = strtotime("+". $layout->meses_comparativo_posteriores . " month");

            $boletos = $condominio->Boletos()
            ->where('status',Boleto::STATUS_PAGO)
            ->where('created_at','>=',date('Y-m-d',$startDate))
            ->where('vencimento','<',date('Y-m-d',$endDate))
            ->get();

            if (!count($boletos)) {
                return "";
            }

            $lista = [];

            $primeira_data = null;
            $ultima_data = null;
            $total = 0;
            $totalPago = 0;


            foreach ($boletos as $bol) {
                if (!$primeira_data) {
                    $primeira_data = strtotime($bol->vencimento);
                }

                if ($primeira_data > strtotime($bol->vencimento)) {
                    $primeira_data = strtotime($bol->vencimento);
                }

                if (!$ultima_data) {
                    $ultima_data = strtotime($bol->vencimento);
                }

                if ($ultima_data <= strtotime($bol->vencimento)) {
                    $ultima_data = strtotime($bol->vencimento);
                }

                $total += $bol->valor;
                $totalPago += ($bol->pago) ? $bol->pago : 0;

                $lista[] = (object) [
                    "descricao" => $bol->descricao,
                    "valor" => format_money($bol->valor,''),
                    "pago" => format_money($bol->valor_pago,''),
                    "vencimento" => date("d/m/Y",strtotime($bol->vencimento))
                ];

            }

            $dados = [
                'lista' => array_chunk($lista, self::LIMITE_LINHAS_RELATORIO) ? array_chunk($lista, self::LIMITE_LINHAS_RELATORIO)[0] : [],
                'total_linhas' => count($lista),
                'boleto' => $boleto,
                'primeira_data' => date("d/m/Y",$primeira_data),
                'ultima_data' => date("d/m/Y"),
                'total' => $total,
                'totalPago' => $totalPago,
                'modulo' => 'pagos'
            ];

            return view("relatorios.boletos",$dados);

        } catch (Exception $e) {
            $this->tratarErro($e);
        }
    }

    public function relatorioBoletos(Condominio $condominio, Boleto $boleto = null,BoletoLayout $layout = null){
        try {

            if (!$layout) {
                if (!$condominio->BoletoLayout) {
                    return "";
                }else{
                    $layout = $condominio->BoletoLayout;
                }
            }

            $startDate = strtotime("-". $layout->meses_comparativo_anteriores . " month");
            $endDate = strtotime("+". $layout->meses_comparativo_posteriores . " month");

            $boletos = $condominio->Boletos()
            ->where('created_at','>=',date('Y-m-d',$startDate))
            ->where('vencimento','<=',date('Y-m-d',$endDate))
            ->get();

            if (!count($boletos)) {
                return "";
            }

            $lista = [];

            $primeira_data = null;
            $ultima_data = null;
            $total = 0;
            $totalPago = 0;


            foreach ($boletos as $bol) {
                if (!$primeira_data) {
                    $primeira_data = strtotime($bol->vencimento);
                }

                if ($primeira_data > strtotime($bol->vencimento)) {
                    $primeira_data = strtotime($bol->vencimento);
                }

                if (!$ultima_data) {
                    $ultima_data = strtotime($bol->vencimento);
                }

                if ($ultima_data <= strtotime($bol->vencimento)) {
                    $ultima_data = strtotime($bol->vencimento);
                }

                $total += $bol->valor;
                $totalPago += ($bol->pago) ? $bol->pago : 0;

                $lista[] = (object) [
                    "id" => $bol->id,
                    "descricao" => $bol->descricao,
                    "valor" => format_money($bol->valor,''),
                    "pago" => format_money($bol->valor_pago,''),
                    "vencimento" => date("d/m/Y",strtotime($bol->vencimento))
                ];

            }

            $dados = [
                'lista' => array_chunk($lista, self::LIMITE_LINHAS_RELATORIO) ? array_chunk($lista, self::LIMITE_LINHAS_RELATORIO)[0] : [],
                'total_linhas' => count($lista),
                'boleto' => $boleto,
                'primeira_data' => date("d/m/Y",$primeira_data),
                'ultima_data' => date("d/m/Y"),
                'total' => $total,
                'totalPago' => $totalPago,
                'modulo' => ''
            ];

            return view("relatorios.boletos",$dados);

        } catch (Exception $e) {
            $this->tratarErro($e);
        }
    }

    public function tratarErro(Exception $e){
        var_dump($e->getTraceAsString());
    }


}
