<?php

namespace App\Services;

// importações de funcionalidades
use Exception;
use Illuminate\Support\Facades\Log;
use DB;

// importações de request

// importações de serviços

class LogService
{

    const TABLE_GERENCIAMENTO_PRINCIPAL_NOME = "gereciamento_principal";
    const TABLE_ARMAZENAMENTO_VALORES_NOME = "armazenamento_valores";
    const TABLE_ARMAZENAMENTO_EXEPTION_NOME = "armazenamento_exeption";
    const CONEXAO_DATABASE_LOG_NOME = "mysql_log";

    const CADASTRAR = "cadastrar";
    const EDITAR = "editar";
    const EXCLUIR = "excluir";
    const ESPECIAL = "especial";

    static function salvar($metodo = null,$usuario = null,$dados = []){
        try {
            if (!$metodo) {
                throw new Exception("Não contem metodo.");
            }

            if (!is_array($dados)) {
                throw new Exception("faltando dados a serem salvos.");
            }

            if (!isset($dados['model']) && !$dados['model'] ) {
                throw new Exception("não contem o model.");
            }
            // print_r($dados);
            // salva a interação principal

            $dadosInsertPrincipal = [];

            if ($metodo != self::ESPECIAL) {
                $dadosInsertPrincipal['interacao'] = $metodo;
            }else{
                if (isset($dados['tipo'])) {

                    $dadosInsertPrincipal['interacao'] = $dados['tipo'];

                }else{

                    $dadosInsertPrincipal['interacao'] = $metodo;

                }
            }

            $dadosInsertPrincipal['usuario_id'] = isset($usuario->id) ? $usuario->id : null;
            $dadosInsertPrincipal['administradora_id'] = isset($dados['administradora_id']) ? $dados['administradora_id'] : null;

            DB::connection(self::CONEXAO_DATABASE_LOG_NOME)->table(self::TABLE_GERENCIAMENTO_PRINCIPAL_NOME)->insert($dadosInsertPrincipal);
            $id = DB::connection(self::CONEXAO_DATABASE_LOG_NOME)->getPdo()->lastInsertId();

            // verifica o metodo
            switch ($metodo) {
                case self::CADASTRAR:
                    $dadosModificados = $dados['model']->getAttributes();
                    $dadosInsertGeral = [];
                    $unic_id_model = uniqid(rand(), true);

                    // salva os valores novos
                    foreach ($dadosModificados as $key => $value) {

                        $dadosInsertGeral[] = [
                            "id_fake" => $unic_id_model,
                            "model_nome_class" => get_class($dados['model']),
                            "campo_nome" => $key,
                            "campo_novo_valor" => $value,
                            "gereciamento_principal_id" => $id,
                            "model_id" => $dados['model']['id']
                        ];

                    }

                    // verifica os relacionamentos
                    if (isset($dados['relacionamentos'])) {
                        foreach ($dados['relacionamentos'] as $relacionamento) {
                            $unic_id_model = uniqid(rand(), true);

                            if (is_array($relacionamento)) {

                                if ($relacionamento["model"]->isDirty()) {

                                    $modificados = $relacionamento["model"]->getDirty();

                                } else if ($relacionamento["model"]->wasChanged()) {

                                    $modificados = $relacionamento["model"]->getChanges();

                                } else  {

                                    $modificados = $relacionamento["model"]->getAttributes();

                                }

                                if (isset($relacionamento['model_dirty'])) {
                                    $modificados = array_merge($modificados,$relacionamento['model_dirty']);
                                }

                            }else {
                                throw new Exception("relacionamento não é array, gereciamento pricipal id {$id}.");
                            }

                            if (!isset($modificados['id'])) {
                                $dadosInsertGeral[] = [
                                    "id_fake" => $unic_id_model,
                                    "model_nome_class" => get_class($relacionamento["model"]),
                                    "campo_nome" => "id",
                                    "campo_novo_valor" => $relacionamento["model"]->id,
                                    "gereciamento_principal_id" => $id,
                                    "model_id" => $relacionamento["model"]["id"]
                                ];

                            }

                            foreach ($modificados as $key => $value) {

                                $dadosInsertGeral[] = [
                                    "id_fake" => $unic_id_model,
                                    "model_nome_class" => get_class($relacionamento["model"]),
                                    "campo_nome" => $key,
                                    "campo_novo_valor" => $value,
                                    "gereciamento_principal_id" => $id,
                                    "model_id" => $relacionamento["model"]["id"]
                                ];

                            }
                        }
                    }

                    DB::connection(self::CONEXAO_DATABASE_LOG_NOME)->table(self::TABLE_ARMAZENAMENTO_VALORES_NOME)->insert($dadosInsertGeral);

                    break;
                case self::EDITAR:
                    $dadosModificados = $dados['model']->getChanges();
                    $dadosInsertGeral = [];
                    $unic_id_model = uniqid(rand(), true);

                    if (isset($dados['model_original_attributes'])) {

                        $dadosIniciais = $dados['model_original_attributes'];

                    } else {

                        $dadosIniciais = $dados['model']->getOriginal();

                    }

                    if (isset($dados['model_dirty'])) {
                        $dadosModificados = array_merge($dadosModificados,$dados['model_dirty']);
                    }

                    // salva os valores novos
                    foreach ($dadosModificados as $key => $value) {

                        $campo_velho = isset($dadosIniciais[$key]) ? $dadosIniciais[$key] : null;

                        $dadosInsertGeral[] = [
                            "id_fake" => $unic_id_model,
                            "model_nome_class" => get_class($dados['model']),
                            "campo_nome" => $key,
                            "campo_novo_valor" =>  is_string($value) ? $value : json_encode($value) ,
                            "campo_velho_valor" => is_string($campo_velho) ? $campo_velho : json_encode($campo_velho) ,
                            "gereciamento_principal_id" => $id,
                            "model_id" => $dados['model']["id"]
                        ];

                    }

                    // verifica os relacionamentos
                    if (isset($dados['relacionamentos'])) {
                        foreach ($dados['relacionamentos'] as $relacionamento) {
                            $unic_id_model = uniqid(rand(), true);

                            if (is_array($relacionamento)) {


                                if ($relacionamento["model"]->isDirty()) {

                                    $modificados = $relacionamento["model"]->getDirty();

                                } else if ($relacionamento["model"]->wasChanged()) {

                                    $modificados = $relacionamento["model"]->getChanges();

                                } else  {

                                    $modificados = $relacionamento["model"]->getMutatedAttributes();

                                }

                                if (isset($relacionamento["model_original_attributes"])) {

                                    $atributos = $relacionamento["model_original_attributes"];

                                }else{

                                    $atributos = $relacionamento["model"]->getAttributes();

                                }

                            } else {
                                throw new Exception("Relacionamento não é array Gerenciamento principal id {$id}.");
                            }

                            if (isset($relacionamento['model_novo'])) {
                                foreach ($atributos as $key => $value) {
                                    $dadosInsertGeral[] = [
                                        "id_fake" => $unic_id_model,
                                        "model_nome_class" => get_class($relacionamento['model']),
                                        "campo_nome" => $key,
                                        "campo_novo_valor" => is_string($value),
                                        "campo_velho_valor" => null,
                                        "gereciamento_principal_id" => $id,
                                        "model_id" => $relacionamento['model']['id']
                                    ];

                                }
                            } else if (isset($relacionamento['deleted_confirmed'])) {

                                    $dadosInsertGeral[] = [
                                        "id_fake" => $unic_id_model,
                                        "model_nome_class" => get_class($relacionamento['model']),
                                        "campo_nome" => 'id',
                                        "campo_velho_valor" => $atributos['id'],
                                        "campo_novo_valor" => "deletado",
                                        "gereciamento_principal_id" => $id,
                                        "model_id" => $relacionamento['model']['id']
                                    ];

                            } else {

                                if (count($modificados)) {

                                    $dadosInsertGeral[] = [
                                        "id_fake" => $unic_id_model,
                                        "model_nome_class" => get_class($relacionamento["model"]),
                                        "campo_nome" => "id",
                                        "campo_velho_valor" => $relacionamento["model"]->id,
                                        "campo_novo_valor" => $relacionamento["model"]->id,
                                        "gereciamento_principal_id" => $id,
                                        "model_id" => $relacionamento['model']['id']
                                    ];

                                }

                                foreach ($modificados as $key => $value) {

                                    $campo_velho = isset($atributos[$key]) ? $atributos[$key] : null;

                                    $dadosInsertGeral[] = [
                                        "id_fake" => $unic_id_model,
                                        "model_nome_class" => get_class($relacionamento['model']),
                                        "campo_nome" => $key,
                                        "campo_velho_valor" => is_string($campo_velho) ? $campo_velho : json_encode($campo_velho),
                                        "campo_novo_valor" => is_string($value) ? $value : json_encode($value) ,
                                        "gereciamento_principal_id" => $id,
                                        "model_id" => $relacionamento['model']['id']
                                    ];

                                }

                            }

                        }

                    }

                    DB::connection(self::CONEXAO_DATABASE_LOG_NOME)->table(self::TABLE_ARMAZENAMENTO_VALORES_NOME)->insert($dadosInsertGeral);

                    // verifica os dados modificados
                    // verifica os relacionamentos
                    // salva os valores antigos e novos
                    break;
                case self::EXCLUIR:
                    // verifica os dados do model
                    $dadosAntigos = $dados['model']->getAttributes();
                    $unic_id_model = uniqid(rand(), true);
                    $dadosInsertGeral = [];

                    $dadosInsertGeral[] = [
                        "id_fake" => $unic_id_model,
                        "model_nome_class" => get_class($dados['model']),
                        "campo_nome" => "id",
                        "campo_velho_valor" => $dados['model']->id,
                        "gereciamento_principal_id" => $id,
                        "model_id" => $dados['model']["id"]
                    ];

                    if (isset($dados['model_dirty'])) {

                        foreach ($dados['model_dirty'] as $key => $value) {

                            $dadosInsertGeral[] = [
                                "id_fake" => $unic_id_model,
                                "model_nome_class" => get_class($dados['model']),
                                "campo_nome" => $key,
                                "campo_novo_valor" => $value,
                                "gereciamento_principal_id" => $id,
                                "model_id" => $dados['model']["id"]
                            ];

                        }

                    } else {

                        foreach ($dadosAntigos as $key => $value) {
                            $dadosInsertGeral[] = [
                                "id_fake" => $unic_id_model,
                                "model_nome_class" => get_class($dados['model']),
                                "campo_nome" => $key,
                                "campo_velho_valor" => $value,
                                "gereciamento_principal_id" => $id,
                                "model_id" => $dados['model']["id"]
                            ];

                        }
                    }

                    // verifica os relacionamentos
                    if (isset($dados['relacionamentos'])) {
                        foreach ($dados['relacionamentos'] as $relacionamento) {
                            $unic_id_model = uniqid(rand(), true);

                            if (is_array($relacionamento)) {

                                $dadosAntigos = $relacionamento["model"]->getAttributes();

                                if (isset($relacionamento['model_dirty'])) {
                                    $dadosAntigos = $relacionamento['model_dirty'];
                                }

                            }else {
                                throw new Exception("relacionamento não é array, gereciamento pricipal id {$id}.");
                            }

                            $dadosInsertGeral[] = [
                                "id_fake" => $unic_id_model,
                                "model_nome_class" => get_class($relacionamento['model']),
                                "campo_nome" => "id",
                                "campo_velho_valor" => $relacionamento['model']->id,
                                "gereciamento_principal_id" => $id,
                                "model_id" => $relacionamento['model']['id']
                            ];

                            foreach ($dadosAntigos as $key => $value) {

                                $dadosInsertGeral[] = [
                                    "id_fake" => $unic_id_model,
                                    "model_nome_class" => get_class($relacionamento['model']),
                                    "campo_nome" => $key,
                                    "campo_velho_valor" => $value,
                                    "gereciamento_principal_id" => $id,
                                    "model_id" => $relacionamento['model']['id']
                                ];

                            }

                        }
                    }

                    DB::connection(self::CONEXAO_DATABASE_LOG_NOME)->table(self::TABLE_ARMAZENAMENTO_VALORES_NOME)->insert($dadosInsertGeral);

                    // salva os valores antigos
                    break;
                case self::ESPECIAL:
                    break;

            }


        } catch (Exception $e) {
            log::info("Não foi possivel salvar o log metodo = {$metodo} mensagem = ".$e->getMessage());
            log::info("trace ".$e->getTraceAsString());
        }
    }


    private function salvarLogs($metodo,$usuario,$dados){

    }

}
