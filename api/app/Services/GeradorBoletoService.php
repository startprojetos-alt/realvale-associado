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
use App\Utils\fpdiExtended as newFpdi;
use App\Services\GeradorRelatorioBoletoService;
use App\Services\validatorService;

// importações de model
use App\Ticket;
use App\BoletoLayout;
use App\Condominio;
use App\Rateio;
use App\Cooperativa;
use App\GlobalConfigs;
use Dompdf\Dompdf;
use Dompdf\Options;

class GeradorBoletoService
{

    private $boletos = null;
    private $pdf = null;
    private $relatorio = null;
    private $modelo = null;
    private $boletoLayout = null;

    private const ERRO_VALIDACAO = "erro.validacao";

    private $loadArray = [
        // 'unidade',
        // 'emissor',
        // 'emissor.banco',
        // 'rateios'
    ];

    private $loadArrayLayout = [
        'modelo'
    ];

    const LOGO_SYSTEMAR = 'img/logo_systemar.png';

    const MARGINS_ARRAY = [
        "left" => 8,
        "top" => 6,
        "right" => 8
    ];

    const CARACTERES_LENGTH = [
        'remetente_manual' => 84,
        'coluna_superior' => 96,
        'rateios' => 49,
        'numero_boleto' => 25,
        'desconto_mensagem' => 50,
        'desconto_mensagem_carne' => 40,
        'mensagem_recalculo' => 34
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

        $this->boletos = collect();
        $this->relatorio = new GeradorRelatorioBoletoService();
        $this->pdf =  new newFpdi(/*'P','mm','A4'*/);
        $this->pdf->SetMargins(
            self::MARGINS_ARRAY['left'],
            self::MARGINS_ARRAY['top'],
            self::MARGINS_ARRAY['right']
        );
        // try {
            $this->pdf->AddFont('Georgia','',"Georgia.php");
            $this->pdf->AddFont('Georgia','B',"Georgia bold.php");
            $this->pdf->AddFont('Georgia','BI',"Georgia bold italic.php");
            $this->pdf->AddFont('Impact','',"Impact.php");
            $this->pdf->AddFont('Impact','B',"Impact.php");
            $this->pdf->AddFont('Impact','BI',"Impact.php");
            $this->pdf->AddFont('Tahoma','',"Tahoma.php");
            $this->pdf->AddFont('Tahoma','B',"Tahoma bold.php");
            $this->pdf->AddFont('Tahoma','BI',"Tahoma bold.php");
            $this->pdf->AddFont('Verdana','',"Verdana.php");
            $this->pdf->AddFont('Verdana','B',"Verdana.php");
            $this->pdf->AddFont('Verdana','BI',"Verdana.php");

        // } catch (Exception $e) {
        //     var_dump($e->getMessage());
        // }

    }

    public function render($ticket){
        // $this->renderBoletos($recalculo);
        
        $globalConfigs = GlobalConfigs::first()->load(["account"]);
        

        $this->pdf->AddPage();
        $this->pdf->SetFont('helvetica','',8);
        
        $this->pdf->Image('http://localhost/realvale_api/public/img/logo.jpeg', 10,5,43,13);
        
        $this->pdf->setX(9);
        $this->pdf->setY(10);
        $this->pdf->Cell(190,3,'REALVALE ASSOCIACAO',0,0,'C');

        $this->pdf->Ln(5);
        $this->pdf->setX(9);
        $this->pdf->SetFont('helvetica','',6);
        $this->pdf->Cell(190,3,'RUA GENERAL OSORIO, 660 SALA 03',0,0,'C');

        $this->pdf->Ln(2);
        $this->pdf->setX(9);
        $this->pdf->Cell(190,3,'VELHA - BLUMENAU / SC - Cep: 89041-000',0,0,'C');

        $this->pdf->Ln(2);
        $this->pdf->setX(9);
        $this->pdf->Cell(190,3,'Tel.: (47) 9268-1849',0,0,'C');
        
        $this->pdf->Ln(2);
        $this->pdf->setX(9);
        $this->pdf->Cell(190,3,'CNPJ: 31.389.733/0001-93',0,0,'C');

        $this->pdf->Ln(3);
        $this->pdf->setX(9);
        $this->pdf->SetFont('helvetica','',8);
        $this->pdf->Cell(190,3,'AO ASSOCIADO',0,0,'L');

        $this->pdf->Ln(4);
        $this->pdf->setX(10);
        $this->pdf->Cell(190,0,'','T',1,'L');
        
        $this->pdf->Ln(2);
        $this->pdf->setX(9);
        $this->pdf->SetFont('helvetica','',7);
        $this->pdf->Cell(190,3,'Seja Bem Vindo a RealVale ' . $ticket->associate->name . '!',0,0,'L');
        
        $this->pdf->Ln(13);
        $this->pdf->setX(9);
        $this->pdf->SetFont('helvetica','',7);
        $this->pdf->Cell(190,3,'Placa: ' . $ticket->vehicle->plate . ' - Ano Modelo: ' . $ticket->vehicle->year ,0,0,'L');

        $this->pdf->Ln(139);

        $this->pdf->setX(10);
        $this->pdf->SetFont('helvetica','',7);
        
        $this->pdf->Cell(30,6,'',1,0,'L',false);
        $this->pdf->Text(12 ,184.3,format_to_pdf('Número do documento'));
        $this->pdf->SetFont('helvetica','B',7);
        $this->pdf->Text(12 ,187.3,format_to_pdf($ticket->document_number));
        
        $this->pdf->Cell(30,6,'',1,0,'L',false);
        $this->pdf->SetFont('helvetica','',7);
        $this->pdf->Text(42 ,184.3,format_to_pdf('Nosso número'));
        $this->pdf->SetFont('helvetica','B',7);
        $this->pdf->Text(42 ,187.3,format_to_pdf($ticket->our_number));
        
        $this->pdf->Cell(23,6,'',1,0,'L',false);
        $this->pdf->SetFont('helvetica','',7);
        $this->pdf->Text(72 ,184.3,format_to_pdf('Data emissão'));
        $this->pdf->SetFont('helvetica','B',7);
        $this->pdf->Text(72 ,187.3,format_to_pdf(date('d/m/Y',strtotime($ticket->issuance_date))));
        
        $this->pdf->Cell(22,6,'',1,0,'L',false);
        $this->pdf->SetFont('helvetica','',7);
        $this->pdf->Text(95 ,184.3,format_to_pdf('Data vencimento'));
        $this->pdf->SetFont('helvetica','B',7);
        $this->pdf->Text(95 ,187.3,format_to_pdf(date('d/m/Y',strtotime($ticket->due_date))));
        
        $this->pdf->Cell(35,6,'',1,0,'L',false);
        $this->pdf->SetFont('helvetica','',7);
        $this->pdf->Text(117 ,184.3,format_to_pdf('Agência/Código beneficiário'));
        $this->pdf->SetFont('helvetica','B',7);
        $this->pdf->Text(117 ,187.3,format_to_pdf($globalConfigs->account->agency . '-' . $globalConfigs->account->code_agency . ' / ' . $globalConfigs->account->beneficiary_code));
        
        $this->pdf->Cell(27,6,'',1,0,'L',false);
        $this->pdf->SetFont('helvetica','',7);
        $this->pdf->Text(152 ,184.3,format_to_pdf('Carteira'));
        $this->pdf->SetFont('helvetica','B',7);
        $this->pdf->Text(152 ,187.3,format_to_pdf($globalConfigs->account->wallet));
        
        $this->pdf->Cell(23,6,'',1,0,'L',false);
        $this->pdf->SetFont('helvetica','',7);
        $this->pdf->Text(179 ,184.3,format_to_pdf('Valor documento'));
        $this->pdf->SetFont('helvetica','B',7);
        $this->pdf->Text(179 ,187.3,format_to_pdf(format_money($ticket->value)));
        
        $this->pdf->Ln(6);
        $this->pdf->setX(10);
        $this->pdf->Cell(190,6,'',1,0,'L',false);
        $this->pdf->SetFont('helvetica','',7);
        $this->pdf->Text(12 ,190.3,format_to_pdf('Pagador'));
        $this->pdf->SetFont('helvetica','B',7);
        $this->pdf->Text(12 ,193.3,format_to_pdf($ticket->associate->name));

        $this->pdf->SetFont('helvetica','',7);
        $this->pdf->Text(89 ,190.3,format_to_pdf('Beneficiário:'));
        $this->pdf->SetFont('helvetica','B',7);
        $this->pdf->Text(103 ,190.3,format_to_pdf('REALVALE ASSOCIACAO CNPJ: 31389733000193'));
        $this->pdf->Text(89 ,193.3,format_to_pdf('RUA GENERAL OSORIO, 660 - SALA 03 - VELHA - BLUMENAU / SC / 89041-000'));
        
        $this->pdf->Ln(8);
        $this->pdf->setX(10);
        $this->pdf->Cell(190,4,'RECIBO PAGADOR',0,0,'R',false);
        
        $this->pdf->Ln(4);
        $this->pdf->setX(10);

        for ($i=0; $i < 64; $i++) { 
            if ($i > 0) {
                $this->pdf->Cell(0.5,0,'',0,0,0,false);
            }
            
            $this->pdf->Cell(2,0,'',1,0,0,false);
            
            if ($i < 64) {
                $this->pdf->Cell(0.5,0,'',0,0,0,false);
            }
        }
        $this->pdf->Ln(4);
        $this->pdf->setX(10);
        $this->pdf->SetFont('helvetica','B',12);
        $this->pdf->Cell(30,6,'AILOS',"R",0,'L',false);
        $this->pdf->SetFont('helvetica','B',13);
        $this->pdf->Cell(20,6,'085-1',"R",0,'C',false);
        $this->pdf->setX($this->pdf->getX() + 2);
        $this->pdf->Cell(140,6,'08591.01008 40997.879800 00000.419010 1 78130000015816',0,0,'L',false);
        $this->pdf->Ln(6);
        $this->pdf->setX(10);

        $this->pdf->Cell(150,6,'',1,0,'L',false);
        $this->pdf->SetFont('helvetica','',7);
        $this->pdf->Text(12 ,212.3,format_to_pdf('Local de pagamento'));
        $this->pdf->SetFont('helvetica','B',7);
        $this->pdf->Text(12 ,215.3,format_to_pdf('Pagável preferencialmente nas cooperativas do sistema AILOS.'));
        
        $this->pdf->Cell(40,6,'',1,0,'L',false);
        $this->pdf->SetFont('helvetica','',7);
        $this->pdf->Text(162 ,212.3,format_to_pdf('Data vencimento'));
        $this->pdf->SetFont('helvetica','B',7);
        $this->pdf->Text(162 ,215.3,format_to_pdf(date('d/m/Y',strtotime($ticket->due_date))));
        $this->pdf->Ln(6);

        $this->pdf->setX(10);
        $this->pdf->Cell(150,6,'',1,0,'L',false);
        $this->pdf->SetFont('helvetica','',7);
        $this->pdf->Text(12 ,218.3,format_to_pdf('Beneficiário: REALVALE ASSOCIACAO CNPJ: 31389733000193'));
        $this->pdf->SetFont('helvetica','B',7);
        $this->pdf->Text(12 ,221.3,format_to_pdf('RUA GENERAL OSORIO, 660 - SALA 03 - VELHA - BLUMENAU / SC / 89041-000.'));

        $this->pdf->Cell(40,6,'',1,0,'L',false);
        $this->pdf->SetFont('helvetica','',7);
        $this->pdf->Text(162 ,218.3,format_to_pdf('Agência/Código Beneficiário'));
        $this->pdf->SetFont('helvetica','B',7);
        $this->pdf->Text(162 ,221.3,format_to_pdf($globalConfigs->account->agency . '-' . $globalConfigs->account->code_agency . ' / ' . $globalConfigs->account->beneficiary_code));
        $this->pdf->Ln(6);

        $this->pdf->setX(10);
        $this->pdf->Cell(25,6,'',1,0,'L',false);
        $this->pdf->SetFont('helvetica','',7);
        $this->pdf->Text(12 ,224.3,format_to_pdf('Data documento'));
        $this->pdf->SetFont('helvetica','B',7);
        $this->pdf->Text(12 ,227.3,format_to_pdf(date('d/m/Y',strtotime($ticket->issuance_date))));

        $this->pdf->Cell(30,6,'',1,0,'L',false);
        $this->pdf->SetFont('helvetica','',7);
        $this->pdf->Text(37 ,224.3,format_to_pdf('Número documento'));
        $this->pdf->SetFont('helvetica','B',7);
        $this->pdf->Text(37 ,227.3,format_to_pdf($ticket->document_number));

        $this->pdf->Cell(30,6,'',1,0,'L',false);
        $this->pdf->SetFont('helvetica','',7);
        $this->pdf->Text(67 ,224.3,format_to_pdf('Espécie documento'));
        $this->pdf->SetFont('helvetica','B',7);
        $this->pdf->Text(67 ,227.3,format_to_pdf('DM'));

        $this->pdf->Cell(30,6,'',1,0,'L',false);
        $this->pdf->SetFont('helvetica','',7);
        $this->pdf->Text(97 ,224.3,format_to_pdf('Aceite'));
        $this->pdf->SetFont('helvetica','B',7);
        $this->pdf->Text(97 ,227.3,format_to_pdf('N'));

        $this->pdf->Cell(35,6,'',1,0,'L',false);
        $this->pdf->SetFont('helvetica','',7);
        $this->pdf->Text(127 ,224.3,format_to_pdf('Data processamento'));
        $this->pdf->SetFont('helvetica','B',7);
        $this->pdf->Text(127 ,227.3,format_to_pdf(date('d/m/Y')));

        $this->pdf->Cell(40,6,'',1,0,'L',false);
        $this->pdf->SetFont('helvetica','',7);
        $this->pdf->Text(162 ,224.3,format_to_pdf('Nosso número'));
        $this->pdf->SetFont('helvetica','B',7);
        $this->pdf->Text(162 ,227.3,format_to_pdf($ticket->our_number));

        $this->pdf->Ln(6);

        $this->pdf->setX(10);
        $this->pdf->Cell(25,6,'',1,0,'L',false);
        $this->pdf->SetFont('helvetica','',7);
        $this->pdf->Text(12 ,230.3,format_to_pdf('Uso do banco'));
        $this->pdf->SetFont('helvetica','B',7);
        // $this->pdf->Text(12 ,233.3,format_to_pdf('25/02/2019'));

        $this->pdf->Cell(30,6,'',1,0,'L',false);
        $this->pdf->SetFont('helvetica','',7);
        $this->pdf->Text(37 ,230.3,format_to_pdf('Carteira'));
        $this->pdf->SetFont('helvetica','B',7);
        $this->pdf->Text(37 ,233.3,format_to_pdf($globalConfigs->account->wallet));
        
        $this->pdf->Cell(30,6,'',1,0,'L',false);
        $this->pdf->SetFont('helvetica','',7);
        $this->pdf->Text(67 ,230.3,format_to_pdf('Espécie'));
        $this->pdf->SetFont('helvetica','B',7);
        $this->pdf->Text(67 ,233.3,format_to_pdf('R$'));

        $this->pdf->Cell(30,6,'',1,0,'L',false);
        $this->pdf->SetFont('helvetica','',7);
        $this->pdf->Text(97 ,230.3,format_to_pdf('Quantidade'));
        $this->pdf->SetFont('helvetica','B',7);
        // $this->pdf->Text(97 ,233.3,format_to_pdf('N'));

        $this->pdf->Cell(35,6,'',1,0,'L',false);
        $this->pdf->SetFont('helvetica','',7);
        $this->pdf->Text(127 ,230.3,format_to_pdf('Valor documento'));
        $this->pdf->SetFont('helvetica','B',7);
        // $this->pdf->Text(127 ,233.3,format_to_pdf('21/09/2022'));

        $this->pdf->Cell(40,6,'',1,0,'L',false);
        $this->pdf->SetFont('helvetica','',7);
        $this->pdf->Text(162 ,230.3,format_to_pdf('(=) Valor documento'));
        $this->pdf->SetFont('helvetica','B',7);
        $this->pdf->Text(162 ,233.3,format_to_pdf(format_money($ticket->value)));

        $this->pdf->Ln(6);

        $this->pdf->setX(10);
        $this->pdf->Cell(150,30,'',1,0,'L',false);
        $this->pdf->SetFont('helvetica','',7);
        $this->pdf->Text(12 ,236.3,format_to_pdf('Instruções de responsabilidade do BENEFICIÁRIO. Qualquer dúvida sobre este boleto contate o BENEFICIÁRIO'));
        $this->pdf->Text(12 ,240.3,format_to_pdf('Pagável preferencialmente nas cooperativas do sistema Ailos. Após vencimento, pagar somente na cooperativa Viacredi.'));
        $this->pdf->Text(12 ,262.3,format_to_pdf('Placa(s):' . $ticket->vehicle->plate));

        $this->pdf->Cell(40,6,'',1,0,'L',false);
        $this->pdf->SetFont('helvetica','',7);
        $this->pdf->Text(162 ,236.3,format_to_pdf('(-) Desconto / Abatimentos'));
        $this->pdf->SetFont('helvetica','B',7);
        // $this->pdf->Text(162 ,233.3,format_to_pdf('158,16'));

        $this->pdf->Ln(6);
        $this->pdf->setX(160);
        $this->pdf->Cell(40,6,'',1,0,'L',false);
        $this->pdf->SetFont('helvetica','',7);
        $this->pdf->Text(162 ,242.3,format_to_pdf('(-) Outras deduções'));
        $this->pdf->SetFont('helvetica','B',7);
        // $this->pdf->Text(162 ,233.3,format_to_pdf('158,16'));

        $this->pdf->Ln(6);
        $this->pdf->setX(160);
        $this->pdf->Cell(40,6,'',1,0,'L',false);
        $this->pdf->SetFont('helvetica','',7);
        $this->pdf->Text(162 ,248.3,format_to_pdf('(+) Multa / Mora'));
        $this->pdf->SetFont('helvetica','B',7);
        // $this->pdf->Text(162 ,233.3,format_to_pdf('158,16'));

        $this->pdf->Ln(6);
        $this->pdf->setX(160);
        $this->pdf->Cell(40,6,'',1,0,'L',false);
        $this->pdf->SetFont('helvetica','',7);
        $this->pdf->Text(162 ,254.3,format_to_pdf('(+) Outros acréscimos'));
        $this->pdf->SetFont('helvetica','B',7);
        // $this->pdf->Text(162 ,233.3,format_to_pdf('158,16'));

        $this->pdf->Ln(6);
        $this->pdf->setX(160);
        $this->pdf->Cell(40,6,'',1,0,'L',false);
        $this->pdf->SetFont('helvetica','',7);
        $this->pdf->Text(162 ,260.3,format_to_pdf('(=) Valor cobrado'));
        $this->pdf->SetFont('helvetica','B',7);
        // $this->pdf->Text(162 ,233.3,format_to_pdf('158,16'));

        $this->pdf->Ln(6);
        $this->pdf->setX(10);
        $this->pdf->Cell(190,12,'',1,0,'L',false);
        $this->pdf->SetFont('helvetica','',7);
        $this->pdf->Text(12 ,266.3,format_to_pdf('Pagador'));
        $this->pdf->Text(12 ,274.3,format_to_pdf('Sacador / Avalista'));
        $this->pdf->SetFont('helvetica','B',7);
        $this->pdf->Text(45 ,266.3,format_to_pdf($ticket->associate->name));
        $this->pdf->Text(45 ,269.3,format_to_pdf( $ticket->associate->address->address . ',' . $ticket->associate->address->number . ' - ' . $ticket->associate->address->complement));
        $this->pdf->Text(45 ,272.3,format_to_pdf('Cep: ' . $ticket->associate->address->cep . ' - ' . $ticket->associate->address->district . ' - ' . $ticket->associate->address->city->name . ' - ' . $ticket->associate->address->city->state->UF));
        $this->pdf->Text(120 ,266.3,format_to_pdf('VENCIMENTO: ' . date('d/m/Y',strtotime($ticket->due_date))));

        $this->pdf->SetFont('helvetica','',7);
        $this->pdf->Text(146 ,278.3,format_to_pdf('Autenticação mecânica - Ficha de Compensação'));

        $url = "https://bwipjs-api.metafloor.com/?bcid=code128&text=" . $ticket->code_bar;
        
        $image = file_get_contents($url);
        $imageBase64 = 'data:image/jpg;base64,'.base64_encode($image);
        
        $tmpName = str_replace(".", "", uniqid(date('sHsisYsmds'),true)) ;

        $temp = tmpfile();
        fwrite($temp, $image);

        $tempPath = stream_get_meta_data($temp)['uri'];

        $file = new \Illuminate\Http\UploadedFile($tempPath, $tmpName . ".png" , null, null, true);

        $file->storeAs('images', $tmpName . '.png');

        fclose($temp);

        $this->pdf->Image('http://localhost/realvale_api/storage/app/images/' . $tmpName . ".png", 10,277,105,13);

        $file_contents = $this->pdf->Output("S",date("Y/m/d").".pdf");
        return base64_encode($file_contents);
    }
}
