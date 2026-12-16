<?php

namespace App\Services;

use App\Administradora;
use App\Usuario;
use App\Autorizacao;
use App\GrupoAcessos;
use App\MapaInteracoes;
use App\ControleAcesso;
use App\Configuracao;
use App\Permissao;
use App\Modulo;
use App\Endereco;

use Exception;

class ImportadorService
{
    private $moduloClass = null;
    private $administradoraString = null;
    private $data = null;

    private $indexMensagem = 0;
    private $infos = [];
    private $erros = [];

    private $model_administradora = null;

    /**
     * path onde fica as bases de administradora.
     *
     * @var string
     */
    protected $basesPath = __DIR__.'/../../database/imports/fdb';

    /**
     * pre-fixo/endereço da classe dos modulos
     *
     * @var string
     */
    protected $moduloPreClass = 'App\Services\import_files\\';

    /**
     * path onde fica as bases de administradora.
     *
     * @var string
     */
    protected $modulesPath = '/import_files';

    /**
     * tipo da conexão que vai ser utilizada na importação da base.
     *
     * @var string
     */
    protected $conexao = "firebird";

    /**
     * os modulos que são posiveis serem feitas as importações.
     *
     * @var array
     */
    protected $modules = [];

    /**
     * os banco de dados que são posiveis serem feitas as importações.
     *
     * @var array
     */
    protected $databases = [];

    public function __construct()
    {

        if (!is_dir($this->basesPath)) {
            $this->error("Caminho das bases não encontrado.");
            $this->info("caminho:".$this->basesPath);
            return;
        }

        // inicia os bancos de dados disponiveis
        $todasOpcoes = scandir($this->basesPath);

        if ($todasOpcoes == false) {
            $this->error("Não foi possivel listar os arquivos de base de dados.");
            return;
        }

        // remove o proprio diretorio e remove o diretorio anterior
        unset($todasOpcoes[array_search('.', $todasOpcoes)]);
        unset($todasOpcoes[array_search('..', $todasOpcoes)]);

        $databases = [];
        foreach ($todasOpcoes as $opt) {
            $databases[] = $opt;
        }

        $this->databases = $databases;

        // inicia os modelos disponiveis
        // Qual pedaço dos dados importar
        $todosModulos = scandir(__DIR__.$this->modulesPath);

        if ($todosModulos == false) {
            $this->error("Não foi possivel listar os modulos de importação.");
            return;
        }

        // remove o proprio diretorio e remove o diretorio anterior
        unset($todosModulos[array_search('ImportacoesModulo.php', $todosModulos)]);
        unset($todosModulos[array_search('model_files', $todosModulos)]);
        unset($todosModulos[array_search('.', $todosModulos)]);
        unset($todosModulos[array_search('..', $todosModulos)]);

        $planoIndex = 1;
        $ordemAtual = 0;
        $modulos = [];
        foreach ($todosModulos as $value) {

            $moduleClass = $this->moduloPreClass . str_replace([".php"], "", $value);

            if (method_exists($moduleClass, "getOrdem")) {
                $ordemAtual = (int) $moduleClass::getOrdem();
            } else {
                $ordemAtual ++;
            }

            if (method_exists($moduleClass, "isModule") && $moduleClass::isModule()) {
                $modulos[] = (object) array(
                    "nome" => str_replace(["Modulo",".php"], "", $value),
                    "class" => $moduleClass,
                    "ordem" => $ordemAtual
                );
            }

        }

        $modulos = collect($modulos)->sortBy("ordem")->toArray();
        $this->modules = $modulos;

    }

    public function setAdministradora($administradora) {
        $this->model_administradora = $administradora;
    }

    public function setAdministradoraDatabase($administradoraString) {
        $this->administradoraString = str_replace(".fdb", "", strtolower($administradoraString) );
    }

    public function importar() {
        // $administradora = $this->argument('administradora');
        // $modulo = $this->argument('modulo');

        ini_set('max_execution_time', '0');
        ini_set('memory_limit', '-1');

        $modulo = $this->moduloClass;
        $administradora = $this->administradoraString;

        $administradoraString = $administradora;

        // buscar a base
            // Cria conexão com o banco de dados.
        config(["database.connections.$this->conexao.database" => $this->basesPath . '/' . $administradora . ".fdb"]);

        if (\DB::connection($this->conexao)->getPdo()) {
            $this->info("Conectado na base de dados com sucesso.\n");
        }else{
            $this->error("não foi possivel se conectar com a base de dados.");
            return;
        }

        $administradoraModel = $this->model_administradora;

        if (!$administradoraModel) {
            $this->error("não foi possivel localizar a administradora.");
            return;
        }

        if (!$modulo) {
            $this->error("não foi possivel localizar o modulo.");
            return;
        }

        $importador = new $modulo($this);
        $importador->setAdministradora($administradoraModel);

        if ($this->data) {
            $importador->setData($this->data);
        }

        $importador->run();

        if (!$importador->getStatus()) {
            foreach ($importador->getErrors() as $erroString) {
                $this->error($erroString);
            }
            return;
        }else{
            $this->info($importador->getResult());
        }

        $this->info('finalizada importação');
    }

    public function verifyAdm($databaseName) {

        $administradoraString = $databaseName;
        $this->administradoraString = $databaseName;

        $administradoraModel = Administradora::where(function($query) use ($administradoraString) {
            $query->where("razao_social","like","%".$administradoraString."%");
            $query->where("nome_fantasia","like","%".$administradoraString."%");
        })->first();

        if ($administradoraModel) {
            $this->model_administradora = $administradoraModel;
            return $administradoraModel;
        } else {
            return false;
        }
    }

    public function startAdm($administradoraString,$bootEmail,$documento) {

        $login = $bootEmail;
        $senha = "alterar_".uniqid();

        $this->info("Login de acesso: $login");
        $this->info("Senha de acesso: $senha");
        $this->info("documento de acesso: ".format_doc($documento));

        s_log("Importação da administradora $administradoraString");
        s_log("documento de acesso: ".format_doc($documento));
        s_log("Login de acesso: $login");
        s_log("Senha de acesso: $senha");

        // criar usuario
        $usuario = new Usuario(array(
          "login" => $login,
          "nome" => $administradoraString,
          "senha" => md5($senha),
          "status" => "ativo",
          "documento" => preg_replace('/D+/', "", $documento),
        ));

        $usuario->save();

        $configuracao = new Configuracao();
        $configuracao->usuario_id     = $usuario->id;
        $configuracao->per_page       = "10";
        $configuracao->cor_principal  = "rackley";
        $configuracao->cor_fundo      = "gray-50";
        $configuracao->cor_menu       = "gray-200";
        $configuracao->linguagem      = "pt-br";
        $configuracao->save();

        $administradoraModel = new Administradora();
        $administradoraModel->razao_social   = $administradoraString;
        $administradoraModel->nome_fantasia  = $administradoraString;
        $administradoraModel->usuario_id     = $usuario->id;
        $administradoraModel->cnpj           = preg_replace('/D+/', "", $documento);
        $administradoraModel->save();

        $endereco = new Endereco();
        $endereco->cep          = "";
        $endereco->numero       = 0;
        $endereco->bairro       = "";
        $endereco->logradouro   = "";
        $endereco->complemento  = "";
        $endereco->proprietario_id  = $administradoraModel->id;
        $endereco->proprietario_type  = Administradora::class;

        $endereco->save();

        // gerar model da autorização
        $autorizacao = new Autorizacao();
        $autorizacao->login = $usuario->login;
        $autorizacao->nome  = $usuario->nome;
        $autorizacao->documento = $usuario->documento;
        $autorizacao->status = Autorizacao::STATUS_CONFIRMADO;
        $autorizacao->administradora_id  = $administradoraModel->id;
        $autorizacao->usuario_id  = $usuario->id;
        $autorizacao->save();

        // gerar model de acesso ah administradora
        $grupo_administrativo = new GrupoAcessos();
        $grupo_administrativo->nome = $administradoraString;
        $grupo_administrativo->acesso_administrativo = true;
        $grupo_administrativo->administradora_id  = $administradoraModel->id;
        $grupo_administrativo->save();

        // gerar model de acesso ah administradora
        $grupo_padrao = new GrupoAcessos();
        $grupo_padrao->nome = "Grupo de acesso padrão.";
        $grupo_padrao->todos = true;
        $grupo_padrao->administradora_id  = $administradoraModel->id;
        $grupo_padrao->save();

        // gerar model de acesso ah administradora
        $mapa_interacao_padrao = new MapaInteracoes();
        $mapa_interacao_padrao->nome = "Mapa de interação padrão.";
        $mapa_interacao_padrao->todos = true;
        $mapa_interacao_padrao->administradora_id  = $administradoraModel->id;
        $mapa_interacao_padrao->save();

        // gerar model de acesso ah administradora
        $controle_acesso_padrao = new ControleAcesso();
        $controle_acesso_padrao->nome = "Controle de acesso padrão.";
        $controle_acesso_padrao->administradora_id  = $administradoraModel->id;
        $controle_acesso_padrao->todos = true;
        $controle_acesso_padrao->save();

        // gerar model de permissão
        $permissao = new Permissao();

        $permissao->autorizacao_id = $autorizacao->id;
        $permissao->grupo_acessos_id = $grupo_administrativo->id;
        $permissao->modulo_id = Modulo::ADMINISTRADORA_MODULO_ID;

        $permissao->save();

        $permissaoColab = new Permissao();
        $permissaoColab->autorizacao_id = $autorizacao->id;
        $permissaoColab->modulo_id = Modulo::COLABORADOR_MODULO_ID;
        $permissaoColab->mapa_interacao_id = $mapa_interacao_padrao->id;
        $permissaoColab->grupo_acessos_id = $grupo_padrao->id;
        $permissaoColab->controle_acesso_id = $controle_acesso_padrao->id;

        $permissaoColab->save();

        $this->model_administradora = $administradoraModel;

        return [
            "login" => $login,
            "documento" => $documento,
            "senha" => $senha,
            "model" => $administradoraModel
        ];

    }

    public function setModule($module)
    {

        foreach ($this->modules as $m) {
            if ($m->nome == $module) {
                $this->moduloClass = $m->class;
                return;
            }
        }

    }

    public function setData($data)
    {
        $this->data = $data;
    }

    public function alert($value)
    {
        $this->error($value);
    }
    public function error($value)
    {
        s_log($value,"error");

        $this->erros[$this->indexMensagem] = $value;
        $this->indexMensagem++;
    }

    public function info($value)
    {
        s_log($value);

        $this->infos[$this->indexMensagem] = $value;
        $this->indexMensagem++;
    }

    public function getMensagens()
    {
        $retorno = [];

        foreach ($this->infos as $key => $m) {
            $retorno[$key] = [ "erro" => false, "text" => $m];
        }

        foreach ($this->erros as $key => $m) {
            $retorno[$key] = [ "erro" => true, "text" => $m];
        }

        return array_values($retorno);
    }

    public function getAdministradoras()
    {
        return $this->databases;
    }

    public function getModules()
    {
        return $this->modules;
    }

    public function getErros()
    {
        return $this->erros;
    }

    public function getInfos()
    {
        return $this->infos;
    }

}
