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
use Neomerx\JsonApi\Encoder\Encoder;

// importações de serviços
use App\Services\JsonApiRequestService;
use App\Utils\fpdiBase as FpdiBase;

// importações de model
use App\ChequeLayout;
use App\Cheque;

class GeradorChequeService
{

    private $boletoLayout = null;

    private const ERRO_VALIDACAO = "erro.validacao";

    private $loadArray = [
        'unidade',
        'emissor',
        'emissor.banco',
        'rateios'
    ];

    private $loadArrayLayout = [
        'modelo'
    ];

    const LOGO_SYSTEMAR = 'img/logo_systemar.png';

    const MARGIN = 0;

    const CARACTERES_LENGTH = [
        'remetente_manual' => 84,
        'coluna_superior' => 96,
        'rateios' => 49,
        'numero_boleto' => 25,
        'desconto_mensagem' => 50,
        'desconto_mensagem_carne' => 40
    ];

    const SIZES_ARRAY = [
      "tamanho_barra_superior" => 6,
      "tamanho_horizontal" => 194.5,
      "tamanho_vertical_header" => 148.5,
      "tamanho_verso_1_horizontal" => 191.75,
      "tamanho_verso_1_vertical" => 91.25,
      "tamanho_verso_2_horizontal" => 191.75,
      "tamanho_verso_2_vertical" => 165,
    ];


    public function __construct(){
        // instancia as classes modelo?
        $this->reset();
    }

    public function reset(){
        $this->pdf =  new FpdiBase();
        $this->pdf->SetMargins(
            self::MARGIN,
            self::MARGIN,
            self::MARGIN,
        );
    }

    public function renderCheque($cheque, $chequelayout){
        try {
            $data = explode('-',$cheque['data']);
            $ano = $data[0];
            $dia = substr($data[2], 0, 2);
            switch ($data[1]) {
                case '01':
                    $mes = 'Janeiro';
                    break;
                case '02':
                    $mes = 'Fevereiro';
                    break;
                case '03':
                    $mes = 'Março';
                    break;
                case '04':
                    $mes = 'Abril';
                    break;
                case '05':
                    $mes = 'Maio';
                    break;
                case '06':
                    $mes = 'Junho';
                    break;
                case '07':
                    $mes = 'Julho';
                    break;
                case '08':
                    $mes = 'Agosto';
                    break;
                case '09':
                    $mes = 'Setembro';
                    break;
                case '10':
                    $mes = 'Outubro';
                    break;
                case '11':
                    $mes = 'Novembro';
                    break;
                case '12':
                    $mes = 'Dezembro';
                    break;
            }

            $valorXY = explode(',',$chequelayout['valorXY']);
            $valorWH = explode(',',$chequelayout['valorWH']);
            $valorX = floatval($valorXY[0]+self::MARGIN);
            $valorY = floatval($valorXY[1]+self::MARGIN);
            $valorW = floatval($valorWH[0]);
            $valorH = floatval($valorWH[1]);

            $portadorXY = explode(',',$chequelayout['portadorXY']);
            $portadorWH = explode(',',$chequelayout['portadorWH']);
            $portadorX = floatval($portadorXY[0]+self::MARGIN);
            $portadorY = floatval($portadorXY[1]+self::MARGIN);
            $portadorW = floatval($portadorWH[0]);
            $portadorH = floatval($portadorWH[1]);

            $cidadeXY = explode(',',$chequelayout['cidadeXY']);
            $cidadeWH = explode(',',$chequelayout['cidadeWH']);
            $cidadeX = floatval($cidadeXY[0]+self::MARGIN);
            $cidadeY = floatval($cidadeXY[1]+self::MARGIN);
            $cidadeW = floatval($cidadeWH[0]);
            $cidadeH = floatval($cidadeWH[1]);

            $mesXY = explode(',',$chequelayout['mesXY']);
            $mesWH = explode(',',$chequelayout['mesWH']);
            $mesX = floatval($mesXY[0]+self::MARGIN);
            $mesY = floatval($mesXY[1]+self::MARGIN);
            $mesW = floatval($mesWH[0]);
            $mesH = floatval($mesWH[1]);

            $anoXY = explode(',',$chequelayout['anoXY']);
            $anoWH = explode(',',$chequelayout['anoWH']);
            $anoX = floatval($anoXY[0]+self::MARGIN);
            $anoY = floatval($anoXY[1]+self::MARGIN);
            $anoW = floatval($anoWH[0]);
            $anoH = floatval($anoWH[1]);

            $memoXY = explode(',',$chequelayout['memoXY']);
            $memoWH = explode(',',$chequelayout['memoWH']);
            $memoX = floatval($memoXY[0]+self::MARGIN);
            $memoY = floatval($memoXY[1]+self::MARGIN);
            $memoW = floatval($memoWH[0]);
            $memoH = floatval($memoWH[1]);

            $numero_extenso = format_to_pdf(ucfirst(format_numero_por_extenso($cheque['valor'])));
            $numero_extenso = str_pad("\n",10,"\n", STR_PAD_LEFT) . $numero_extenso;
            $fonte_fator = 2.32;
            $tamanho_texto = round(strlen($numero_extenso) * $fonte_fator);
            $linhas = [];

            $indexLineBreak = round($memoW / $fonte_fator);
            $linha1 = substr($numero_extenso, 0, $indexLineBreak);
            $linha2 = substr($numero_extenso, $indexLineBreak, $indexLineBreak * 2);
            array_push($linhas, str_pad($linha1, $indexLineBreak, ' * '));
            array_push($linhas, str_pad($linha2, $indexLineBreak, ' * '));

            $diaMes = $dia . "   " . $mes;

            $this->pdf->AddPage();
            $this->pdf->SetFont('Courier','',11);

            $this->pdf->SetXY(0+self::MARGIN,0+self::MARGIN);
            $this->pdf->Cell(175,80,'',0,0);

            $this->pdf->SetXY($valorX,$valorY);
            $this->pdf->Cell($valorW,$valorH,format_money($cheque['valor']),0,0,"R");

            $this->pdf->SetXY($portadorX,$portadorY);
            $this->pdf->Cell($portadorW,$portadorH,format_to_pdf($cheque['nominal']),0,0,"L");

            $this->pdf->SetXY($cidadeX,$cidadeY);
            $this->pdf->Cell($cidadeW,$cidadeH,format_to_pdf($cheque['cidade'].','),0,0,"R");

            $this->pdf->SetXY($mesX,$mesY);
            $this->pdf->Cell($mesW,$mesH,format_to_pdf($diaMes),0,0,"L");

            $this->pdf->SetXY($anoX,$anoY);
            $this->pdf->Cell($anoW,$anoH,format_to_pdf($ano),0,0,"R");

            $this->pdf->SetXY($memoX,$memoY);
            $this->pdf->MultiCell($memoW,$memoH,'',0,"L",0);

            $this->pdf->SetY($memoY);
            foreach ($linhas as $key => $texto) {
                $this->pdf->SetX($memoX);
                $this->pdf->Cell($memoW,6,$texto);
                $this->pdf->Ln();
            }
            // $this->pdf->Text($memoX,$memoY + 4,format_to_pdf(ucfirst(format_numero_por_extenso($cheque['valor']))));

            $file_contents = $this->pdf->Output("S",date("Y/m/d").".pdf");
            return base64_encode($file_contents);
        } catch (Exception $e) {
            $this->loadErroPage($e,[]);
        }
    }

    public function renderChequePreview($chequelayout){
        try {
            $valorXY = explode(',',$chequelayout['valorXY']);
            $valorWH = explode(',',$chequelayout['valorWH']);
            $valorX = floatval($valorXY[0]+self::MARGIN);
            $valorY = floatval($valorXY[1]+self::MARGIN);
            $valorW = floatval($valorWH[0]);
            $valorH = floatval($valorWH[1]);

            $portadorXY = explode(',',$chequelayout['portadorXY']);
            $portadorWH = explode(',',$chequelayout['portadorWH']);
            $portadorX = floatval($portadorXY[0]+self::MARGIN);
            $portadorY = floatval($portadorXY[1]+self::MARGIN);
            $portadorW = floatval($portadorWH[0]);
            $portadorH = floatval($portadorWH[1]);

            $cidadeXY = explode(',',$chequelayout['cidadeXY']);
            $cidadeWH = explode(',',$chequelayout['cidadeWH']);
            $cidadeX = floatval($cidadeXY[0]+self::MARGIN);
            $cidadeY = floatval($cidadeXY[1]+self::MARGIN);
            $cidadeW = floatval($cidadeWH[0]);
            $cidadeH = floatval($cidadeWH[1]);

            $mesXY = explode(',',$chequelayout['mesXY']);
            $mesWH = explode(',',$chequelayout['mesWH']);
            $mesX = floatval($mesXY[0]+self::MARGIN);
            $mesY = floatval($mesXY[1]+self::MARGIN);
            $mesW = floatval($mesWH[0]);
            $mesH = floatval($mesWH[1]);

            $anoXY = explode(',',$chequelayout['anoXY']);
            $anoWH = explode(',',$chequelayout['anoWH']);
            $anoX = floatval($anoXY[0]+self::MARGIN);
            $anoY = floatval($anoXY[1]+self::MARGIN);
            $anoW = floatval($anoWH[0]);
            $anoH = floatval($anoWH[1]);

            $memoXY = explode(',',$chequelayout['memoXY']);
            $memoWH = explode(',',$chequelayout['memoWH']);
            $memoX = floatval($memoXY[0]+self::MARGIN);
            $memoY = floatval($memoXY[1]+self::MARGIN);
            $memoW = floatval($memoWH[0]);
            $memoH = floatval($memoWH[1]);

            $this->pdf->AddPage();
            $this->pdf->SetFont('Courier','',11);

            $this->pdf->SetXY(0+self::MARGIN,0+self::MARGIN);
            $this->pdf->Cell(175,80,'',1,0);

            $this->pdf->SetXY($valorX,$valorY);
            $this->pdf->MultiCell($valorW,$valorH,'',1,"R",0);
            $this->pdf->Text($valorX,$valorY + 3,format_to_pdf('Valor'));

            $this->pdf->SetXY($portadorX,$portadorY);
            $this->pdf->MultiCell($portadorW,$portadorH,'',1,"L",0);
            $this->pdf->Text($portadorX,$portadorY + 3,format_to_pdf('Portador'));

            $this->pdf->SetXY($cidadeX,$cidadeY);
            $this->pdf->MultiCell($cidadeW,$cidadeH,'',1,"L",0);
            $this->pdf->Text($cidadeX,$cidadeY + 3,format_to_pdf('Cidade'));

            $this->pdf->SetXY($mesX,$mesY);
            $this->pdf->MultiCell($mesW,$mesH,'',1,"C",0);
            $this->pdf->Text($mesX,$mesY + 3,format_to_pdf('Mês'));

            $this->pdf->SetXY($anoX,$anoY);
            $this->pdf->MultiCell($anoW,$anoH,'',1,"R",0);
            $this->pdf->Text($anoX,$anoY + 3,format_to_pdf('Ano'));

            $this->pdf->SetXY($memoX,$memoY);
            $this->pdf->MultiCell($memoW,$memoH,'',1,"L",0);
            $this->pdf->Text($memoX,$memoY + 4,ucfirst(format_numero_por_extenso(1540)));

            $file_contents = $this->pdf->Output("S",date("Y/m/d").".pdf");
            return base64_encode($file_contents);
        } catch (Exception $e) {
            $this->loadErroPage($e,[]);
        }
    }

    private function loadErroPage($erro,$dados = ''){
        $mensagem = $erro;

        if (!is_string($erro) && get_class($erro) == Exception::class) {
            $mensagem = $erro->getMessage();
        }

        $this->pdf =  new FpdiBase(/*'P','mm','A4'*/);

        $this->pdf->SetMargins(
            self::MARGIN,
            self::MARGIN,
            self::MARGIN
        );

        $this->pdf->setSourceFile(base_path("resources/views/boletos/layouts/folha_branca.pdf"));
        $pageFrente = $this->pdf->importPage(1);
        $this->pdf->AddPage();
        $this->pdf->useTemplate($pageFrente, 0, 0, null, null, true);
        $this->pdf->SetFont('Courier','U',15);

        $this->pdf->MultiCell(
            190,
            6,
            format_to_pdf($mensagem),
            0,
            "C",
        );

        $this->pdf->MultiCell(
            190,
            6,
            format_to_pdf( isset($dados->mensagem) ? $dados->mensagem : $dados ),
            0,
            "C",
        );

    }

    public function returnFile(){
        $this->pdf->Output('S');
    }

}
