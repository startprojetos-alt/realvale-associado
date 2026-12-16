<?php

namespace App\Services;

use Illuminate\Support\Collection;
use App\Boleto;

use \Exception;

class GeradorRemessaService
{

    const MODULES_PATH = "Services/CnabBancos";


    /**
    *
    * array do emissores indexados por seus ids
    *
    */
    private $emissores = [];

    /**
    *
    * array de arrays, contendo boletos indexoados por emissor id
    *
    */
    private $boletos = [];

    /**
     *
     * armazena todos os modulos disponives indexado por codigo-banco
     *  xxx-x
     *
    */
    private $modulos = [];

    /**
     *
     *  Verifica se utiliza api
     *
    */
    private $utiliza_api = [];

    // private $cnab240 = false;
    // private $cnab400 = false;

    public function __construct(){
        // carrega os modulos nessesarios

        $modulePath = app_path(self::MODULES_PATH);

        // verificar as configurações
        $todasOpcoes = scandir($modulePath);

        if ($todasOpcoes == false) {
            throw new Exception("não possivel escanear os arquivos de modulos", 500);
        }

        // remove o proprio diretorio e remove o diretorio anterior
        unset($todasOpcoes[array_search('.', $todasOpcoes)]);
        unset($todasOpcoes[array_search('..', $todasOpcoes)]);
        unset($todasOpcoes[array_search('BaseCnabModule.php', $todasOpcoes)]);

        foreach ($todasOpcoes as $key => $ops) {
            $todasOpcoes[$key] = str_replace(".php", "", $ops);

            $class = $this->getModuleClass($todasOpcoes[$key]);
            $bancoCode = $class::getBancoCode();

            $this->modulos[$bancoCode] = $class;

        }

    }

    public function getModuleClass($class){
        return "App\\Services\\CnabBancos\\{$class}";
    }

    public function registrarBoletos($autorizacao = null) {
        $retorno = [];
        $erro = false;
        $status = false;
        $mensagem = "";
        $mensagens = [];
        $action = false;

        // para cada emissor vai carregar o modulo de banco nessesario
        foreach ($this->boletos as $emissor_id => $boletos) {
            try {

                $emissor = $this->emissores[$emissor_id];
                $bancoCode = $emissor->banco->numero;

                if (!isset($this->modulos[$bancoCode])) {
                    $erro = true;
                    $retorno[] = (object) array(
                        "sucesso" => false,
                        "mensagem" => "backEnd.erro.cnab.naoConfigurado#$bancoCode"
                    );
                    $mensagem = "backEnd.erro.cnab.naoConfigurado#$bancoCode";
                    $mensagens[] = "backEnd.erro.cnab.naoConfigurado#$bancoCode";
                    continue;
                }

                $class = $this->modulos[$bancoCode];
                $module = new $class();

                $module->setEmissor($emissor);

                if (isset($module->isUsingApi)) {
                    $module->isUsingApi = $this->utiliza_api;
                }

                // passa os boletos para o modulo
                $moduleResponce = $module->gerarCnab($boletos,$autorizacao);

                // adiciona o resultado a resposta
                if ($moduleResponce && $moduleResponce->status) {

                    if (!is_string($moduleResponce->file)) {
                        throw new Exception("backEnd.erro.remessa.fileGeradoInvalido", 500);
                    }

                    $retorno[] = (object) array(
                        "sucesso" => true,
                        "emissor_id" => $emissor_id,
                        "identificacao" => isset($moduleResponce->identificacao) ? $moduleResponce->identificacao : null ,
                        "isApi" => $moduleResponce->isApi,
                        "file" => $moduleResponce->file ? $moduleResponce->file : null ,
                        "boletos_ids" => $boletos->pluck("id")->toArray()
                    );

                } else if ($moduleResponce && isset($moduleResponce->passos_multiplos) && $moduleResponce->passos_multiplos) {

                    $moduleResponce->sucesso = $moduleResponce->status;
                    $moduleResponce->mensagem = isset($moduleResponce->mensagem) ? $moduleResponce->mensagem : "backEnd.erro.cnab.falhaGeracao";
                    $moduleResponce->action = isset($moduleResponce->action) ? $moduleResponce->action : null ;

                    if ($moduleResponce->action) {
                        $action = true;
                    }

                    $retorno[] = $moduleResponce;

                } else {

                    $moduleResponce->mensagem = isset($moduleResponce->mensagem) ? $moduleResponce->mensagem : "backEnd.erro.cnab.falhaGeracao";

                    $erro = true;
                    $retorno[] = (object) array(
                        "sucesso" => false,
                        "mensagem" => "backEnd.erro.cnab.falhaGeracao" ,
                        // "exeption" => $e
                    );
                    $mensagem = $moduleResponce->mensagem;
                    $mensagens[] = "backEnd.erro.cnab.falhaGeracao";

                }

            } catch (Exception $e) {

                $erro = true;
                $retorno[] = (object) array(
                    "sucesso" => false,
                    "mensagem" => $e->getMessage(),
                    "exeption" => get_e_info($e)
                );

            }
        }

        if (!$erro) {
            $status = true;
        }

        return (object) array(
            "sucesso" => $status,
            "action" => $action,
            "resultados" => $retorno,
            "mensagem" => $mensagem,
            "mensagens" => $mensagens,
        );

    }

    public function addBoletos(Collection $boletos) {
        // $boletos->load(["emissor","emissor.banco"]);

        for ($i=0; $i < $boletos->count(); $i++) {

            $boleto = $boletos->get($i);

            $this->addBoleto($boleto);

        }
    }

    public function addBoleto(Boleto $boleto) {

        // verifica se dado emissor foi adicionado
        if (!isset($this->emissores[$boleto->emissor->id])) {
            // se não, adiciona
            $this->emissores[$boleto->emissor->id] = $boleto->emissor;
        }

        // verifica se o dado emissor foi adicionado na lista de boletos
        if (!isset($this->boletos[$boleto->emissor->id])) {
            // se não, adiciona
            $this->boletos[$boleto->emissor->id] = collect();
        }

        // adiciona o boleto a lista
        $this->boletos[$boleto->emissor->id]->push($boleto);

    }

    public function setApiControll($value)
    {
        $this->utiliza_api = $value;
    }

}
