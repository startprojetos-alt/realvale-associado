<?php

namespace App\Services;

// importações de funcionalidades
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;

// importações de request
// use Illuminate\Database\Eloquent\Collection;
// use Neomerx\JsonApi\Encoder\Encoder;

// importações de serviços
// use Fpdf\Fpdf;
// use App\Utils\fpdiExtended as Fpdi;
// use App\Utils\fpdiBase as FpdiBase;
// use Spipu\Html2Pdf\Html2Pdf;
use App\Utils\fpdiExtended as Fpdi;
use App\Utils\fpdiRelatorio as fpdiRelatorio;

use Mpdf\Mpdf;
use Mpdf\HTMLParserMode;
use Mpdf\Output\Destination;

// importações de model
use App\Condominio;
use App\Relatorio;

define("_MPDF_TEMP_PATH", storage_path( 'temp'));

class GeradorRelatorioService
{

    /**
     *
     * formato do pacote usado para gerar o pdf
     *
     **/
    private $formato = null;

    /**
     *
     * instancia do pacote usado para gerar o pdf
     *
     **/
    private $pdf = null;

    /**
     *
     * model que é usado para configuração do relatorio
     *
     **/
    private $configuracoes = null;

    /**
     *
     * dados buscados para o relatorio
     *
     **/
    private $dados = null;

    /**
     *
     * variaves para relatorios customizados
     *
     **/
    private $relatorioCustom = false;
    private $retornoCustom = null;

    /**
     *
     * variaveis para controle de modulo
     *
     **/
    private $tipoAtual = null;
    private $moduleAtual = null;
    private $funcaoAtual = null;

    /**
     *
     * retorno como pdf e n como string
     *
     **/
    private $outputView = false;

    public function __construct($formato = self::GERADOR_FPDI){

        $this->formato = $formato;
        $this->modulesFilesClasses = $this->getModuleClasses();
    }

    const GERADOR_FPDI = "gerador_fpdi";
    const GERADOR_MPDF = "gerador_mpdf";

    const FORMATOS = [
        "gerador_mpdf" => Mpdf::class,
        "gerador_fpdi" => fpdiRelatorio::class
    ];

    const MARGINS_ARRAY = [
        "left" => 8,
        "top" => 6,
        "right" => 8
    ];

    const MODULES_PATH = "Services/Relatorios";

    public function reset($formato){

        $class = self::FORMATOS[$formato];

        switch ($formato) {
            case self::GERADOR_FPDI:
                $pdf = new $class();
                $this->pdf = $pdf;
                $pdf->AddPage();
                $pdf->SetFont('Times','B',10);
                break;
            case self::GERADOR_MPDF:

                $pdf = new $class([
                    // "margin_top" => 5,
                    "margin_left" => 5,
                    "margin_right" => 5,
                    'tempDir' => storage_path( 'temp'),
                ]);


                $this->pdf = $pdf;

                $pdf->autoMarginPadding = 0;
                break;
        }

    }

    public function prepararRelatorio(Relatorio $relatorio){
        try {
            $instanciaModule = new $this->moduleAtual;
            $configuracaoModule = $instanciaModule::CONFIGURACAO;

            $this->configuracoes = $relatorio;
            $this->funcaoAtual = $relatorio->funcao;
            $this->instanciaModule = $instanciaModule;

            s_log("Iniciando geração do relatorio ".$this->configuracoes->funcao ? $this->configuracoes->funcao  : $this->configuracoes->tipo  );
            s_log(s_usage());

            // verifica o medelo de pdf
            if (isset($configuracaoModule["formato"]) && $configuracaoModule["formato"]) {
                $this->reset($configuracaoModule["formato"]);
                $this->formato = $configuracaoModule["formato"];
            }else{
                $this->reset(self::GERADOR_FPDI);
                $this->formato = self::GERADOR_FPDI;
            }


            // verifica se n é custom
            if (isset($configuracaoModule["custom"])) {
                if ($configuracaoModule["custom"]) {
                    $this->relatorioCustom = true;
                    $this->retornoCustom = $instanciaModule->fucaoCustomizada($relatorio);
                    return;
                } else if (isset($instanciaModule::CONFIGURACAO_RELATORIOS[$this->funcaoAtual]["custom"])) {
                    $config = $instanciaModule::CONFIGURACAO_RELATORIOS[$this->funcaoAtual];

                    if ($config["custom"]) {
                        if (isset($config["formato"]) && $config["formato"]) {
                            $this->formato = $config["formato"];
                            $this->reset($config["formato"]);
                        }

                        $this->relatorioCustom = true;
                        $this->retornoCustom = $instanciaModule->fucaoCustomizada($relatorio);
                        return;
                    }
                }
            }

            if (isset($configuracaoModule["modelado"]) && $configuracaoModule["modelado"]) {
                $instanciaModule->configurarPdf($this->pdf,$relatorio);
            } else {

                // verifica headers e footer compostos

                // prepara os headers

                // prepara o footer

            }

            // Salva o status

        } catch (Html2PdfException $e) {
            $html2pdf->clean();
            $formatter = new ExceptionFormatter($e);

            return $this->tratarErro($e);
        }
    }

    public function retornarRelatorio(){
        try {

            $retorno = null;

            // Caso seja um relatorio custom ele vai retornar direto o 64 encoded para o usuario
            if ($this->relatorioCustom) {

                s_log("fim geração do relatorio ");
                s_log(s_usage());

                return $this->retornoCustom;
            }

            $configuracoes = $this->configuracoes;
            $instanciaModule = $this->instanciaModule;

            switch ($this->formato) {
                case self::GERADOR_FPDI:

                    $pdf = $this->pdf;
                    $retornoDecoded = $pdf->Output("S");

                    $retorno = "data:application/pdf;base64," . base64_encode($retornoDecoded);

                    break;

                case self::GERADOR_MPDF:
                    ini_set("pcre.backtrack_limit", 10**10);
                    // ini_set('memory_limit', '-1');

                    if (!isset($instanciaModule::CONFIGURACAO_RELATORIOS[$this->funcaoAtual])) {
                        throw new Exception("Faltando configuração da função [".$this->funcaoAtual."] dentro do module ", 500);
                    }

                    $configuracaoFuncao = $instanciaModule::CONFIGURACAO_RELATORIOS[$this->funcaoAtual];
                    $configuracaoHeader = $instanciaModule->getHeaderConfiguration($configuracaoFuncao["header"]);
                    $configuracaoFooter = $instanciaModule->getFooterConfiguration($configuracaoFuncao["footer"]);
                    $configuracaoStyle = $instanciaModule->getStyleConfiguration($configuracaoFuncao);

                    // Configura a pagina
                    $this->pdf->PageNumSubstitutions[] = [
                        'from' => 1,
                        // 'from' => $configuracoes->pagina_numero ? $configuracoes->pagina_numero + 1 : 1,
                        'reset' => $configuracoes->pagina_inicial ? $configuracoes->pagina_inicial : 1 ,
                        'type' => 0,
                        "suppress" => "OFF"
                    ];

                    // configura orientação
                    if (isset($configuracaoFuncao["orientacao"])) {
                        $this->pdf->CurOrientation = $configuracaoFuncao["orientacao"];
                    }

                    // escreve o style
                    $styleHtml = view($configuracaoStyle["template"]);
                    $this->pdf->WriteHTML($styleHtml,HTMLParserMode::HEADER_CSS);

                    // excreve o header
                    $this->pdf->setAutoTopMargin = $configuracaoHeader["setAutoTopMargin"];

                    if (method_exists($instanciaModule, "getHeaderData")) {
                        $headerData = $instanciaModule->getHeaderData($configuracaoHeader["nome"],$configuracoes);
                    }else{
                        $headerData = $instanciaModule->getHeaderDataDefault($configuracaoHeader["nome"],$configuracoes);
                    }

                    if ($configuracoes->pagina_numero) {
                        $headerData["alter_page_count"] = $configuracoes->pagina_numero;
                    }

                    $headerHtml = view($configuracaoHeader["template"],$headerData);

                    $this->pdf->SetHTMLHeader([
                        "html" => $headerHtml,
                        "h" => $configuracaoHeader["height"]
                    ]);

                    // escreve o footer
                    if (method_exists($instanciaModule, "getFooterData")) {
                        $footerData = $instanciaModule->getFooterData($configuracaoFooter["nome"],$configuracoes);
                    }else{
                        $footerData = $instanciaModule->getFooterDataDefault($configuracaoFooter["nome"],$configuracoes);
                    }

                    $footerHtml = view($configuracaoFooter["template"],$footerData);

                    $this->pdf->SetHTMLFooter([
                        "html" => $footerHtml,
                        "h" => $configuracaoHeader["height"]
                    ]);

                    if (!isset($configuracaoFuncao["dados"])) {
                        throw new Exception("faltando função de dados do relatorio ".$this->funcaoAtual, 500);
                    }

                    // Ecreve o corpo do relatorio
                    $relatorioData = $this->instanciaModule->{$configuracaoFuncao["dados"]}($configuracoes);

                    $relatorioHtml = view($configuracaoFuncao["template"],$relatorioData);

                    $relatorioHtml = trim(mimify_html($relatorioHtml));


                    $this->pdf->WriteHTML($relatorioHtml,HTMLParserMode::HTML_BODY);

                    $destination = Destination::STRING_RETURN;

                    if ($this->outputView === true) {
                        s_log("fim geração do relatorio ");
                        s_log(s_usage());

                        $destination = Destination::INLINE;
                    }

                    $stringReturn = $this->pdf->Output($configuracaoFuncao["titulo_documento"],$destination);

                    $retorno = "data:application/pdf;base64," . base64_encode($stringReturn);

            }

            s_log("fim geração do relatorio ");
            s_log(s_usage());

            unset($this->pdf);

            return $retorno;

        } catch (Exception $e) {
            return $this->tratarErro($e);
        }
    }

    public function setTipo($tipo) {

        foreach ($this->modulesFilesClasses as $classString) {
            $class = $this->getModuleClass($classString);

            if (strtolower(trim($class::TIPO_RELATORIO)) == strtolower(trim($tipo))) {
                $this->tipoAtual = $tipo;
                $this->moduleAtual = $class;
                return true;
            }
        }

        return false;
    }

    public function verificarFuncaoModule($funcao) {
        if (!$this->tipoAtual || !$this->moduleAtual ) {
            throw new Exception("tipo atual de relatorio não configurado", 500);
        }

        if (!$this->moduleAtual::RELATORIOS_PERMITIDOS) {
            throw new Exception("modulo não configurado", 500);
        }

        if ($this->moduleAtual::RELATORIOS_PERMITIDOS === true) {
            return true;
        }

        if (isset($this->moduleAtual::RELATORIOS_PERMITIDOS[$funcao])) {

            $this->funcaoAtual = $funcao;

            return true;
        }else{
            return false;
        }

    }

    public function getModuleClass($class){
        return "App\\Services\\Relatorios\\{$class}";
    }

    public function getModuleClasses() {
        $modulePath = app_path(self::MODULES_PATH);

        // verificar as configurações
        $todasOpcoes = scandir($modulePath);

        if ($todasOpcoes == false) {
            throw new Exception("não possivel escanear os arquivos de modulos", 500);
        }

        // remove o proprio diretorio e remove o diretorio anterior
        unset($todasOpcoes[array_search('.', $todasOpcoes)]);
        unset($todasOpcoes[array_search('..', $todasOpcoes)]);
        unset($todasOpcoes[array_search('BaseModule.php', $todasOpcoes)]);

        foreach ($todasOpcoes as $key => $ops) {
            $todasOpcoes[$key] = str_replace(".php", "", $ops);
        }

        return $todasOpcoes;
    }

    public function getValoresPadroes() {

        if (!$this->moduleAtual::RELATORIOS_PERMITIDOS) {
            throw new Exception("modulo não configurado", 500);
        }

        return $this->moduleAtual::VALORES_PADROES;
    }

    public function tratarErro(Exception $e){


        $dados = [
            "erro" => [
                "mensagem" => $e->getMessage(),
                "arquivo" => $e->getFile(),
                "linha" => $e->getLine(),
                "stack" => $e->getTraceAsString(),
            ]
        ];


        $html = view("relatorios.erroRelatorio",$dados);

        s_log("deu erro");
        s_log($dados);

        $mpdf = new Mpdf();
        $mpdf->WriteHTML($html,HTMLParserMode::HTML_BODY);

        $stringReturn = $mpdf->Output("erro.pdf",Destination::STRING_RETURN);
        return "data:application/pdf;base64," . base64_encode($stringReturn);
    }

    public function carregarDados($dados){
        $this->dados = $dados;
        return $this->dados;
    }

    public function outputView($value=false)
    {
        $this->outputView = $value;
    }

}
