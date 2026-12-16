<?php

namespace app\Http\Middleware;

use Neomerx\JsonApi\Encoder\Encoder;
use Neomerx\JsonApi\Schema\Error;
use App\Services\JsonApiErrorService;
use App\http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Config;

use Exception;
use Closure;

class ValidadorSessaoWeb
{
    const STATUS_ERRO = 403;

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    // public function handle($request, Closure $next)
    {
        $usuario = $request->user();

        $usuario_data = $usuario->buscarDadosCache();

        // valida a rota
        try {
            $request_valida = $this->validar_request($request,$usuario_data);

            if (is_array($request_valida)) {
                return $this->errorHandle(new \Exception("backEnd.erro.user.notAutorize",self::STATUS_ERRO),$request_valida);
            } else if ($request_valida === false) {
                $usuario->change_should_unload(true);
            }

        } catch (Exception $e) {
            return $this->errorHandle($e,self::STATUS_ERRO);
        }


        // continua a requisição

        return $next($request);
    }


    /**
    *
    * valida a request referente ao usuario logado
    *
    * ele utiliza o cache salvo em usuario_data_[id]
    *
    */
    public function validar_request($request,$usuario_data){

        $regras_validacao = Config::get("roulesRoute");

        $valido = false; // se algumas das autorizações alterar a variavel, dada ação é permitida

        $mensagens = [];

        $rota_atual = $request->segments();
        $metodo = $request->method();

        $hora_atual = strtotime(date("H:i"));
        $dia_semana = $this->diaSemanaPortugues();

        if ($rota_atual[0] != 'app') {
            throw new Exception("Fora da app");
        }

        $usuario_id = $usuario_data["id"];
        foreach ($usuario_data['permissions'] as $permission) {
            if ($permission['is_administrador']) {
                $valido = true;
            }
            if ($permission['is_consultor']) {
                $valido = true;
            }
            if ($permission['is_funcionário']) {
                $valido = true;
            }
            if ($permission['is_gerente']) {
                $valido = true;
            }
        }
        // $rotas_permitidas = $regras_validacao["ROTAS_NAO_VALIDAVEIS"];
        // if (count($usuario_data['autorizacoes']) === 0) {
        //     return false;
        // }

        // // valida rotas que são permitidas para todos, inclusive para aqueles que n tem autorização
        // if (
        //     isset($rota_atual[1]) &&
        //     isset($rota_atual[2]) &&
        //     $rota_atual[1] === "usuarios" &&
        //     $metodo === "PATCH" &&
        //     (int) $rota_atual[2] === $usuario_id
        // ) {

        //     return true;
        // }

        // if (in_array($rota_atual[1], $rotas_permitidas)) {
        //     return true;
        // }

        // vai passando pelas autorizações para virificar se algumas delas libera para o usuario;
        // foreach ($usuario_data['autorizacoes'] as $autorizacao) {

        //     if ($valido) {
        //         continue;
        //     }

        //     $rotas_invertidas = array_flip($regras_validacao['ROTAS_CONDOMINIAIS']);

        //     // valida se ele pode
        //     if (!$autorizacao['is_administradora'] && !$autorizacao['is_colaborador'] && !$autorizacao['is_condomino'] ) {
        //         $mensagens[] = "autorizacao [id] => (".$autorizacao['id'].") não te da permissão alguma. ";
        //         continue;
        //     }

        //     // validar rota simples
        //     // rotas que somente quem tem permissão de administrador pode usar
        //     if ( in_array($rota_atual[1],$regras_validacao['ROTAS_ADMINISTRATIVAS']) && $metodo != "GET" && !$autorizacao['is_administradora']  ) {
        //         if ($rota_atual[1] === "usuarios" && $metodo === "PATCH" && (int) $rota_atual[2] === $usuario_id ) {
        //             $valido = true;
        //             continue;
        //         } else if ($autorizacao['is_colaborador']) {
        //             if ( !in_array($rota_atual[1],$regras_validacao['ROTAS_COLABORATIVAS'])) {
        //                 $mensagens[] = "autorizacao [id] => (".$autorizacao['id'].") não te da de acessar as rotas administrativas. ";
        //                 continue;
        //             }
        //         } else if ($autorizacao['is_condomino']) {
        //             if ( !in_array($rota_atual[1],$regras_validacao['ROTAS_CONDOMINIAIS'])) {
        //                 $mensagens[] = "autorizacao [id] => (".$autorizacao['id'].") não te da de acessar as rotas administrativas. ";
        //                 continue;
        //             }
        //         }

        //     } else if ($autorizacao['is_administradora'] && in_array($rota_atual[1],$regras_validacao['ROTAS_ADMINISTRATIVAS'])) {
        //         // permite o cara se ele tem autorização de aministrador
        //         $valido = true;
        //         continue;
        //     }

        //     // valida se a rota é validada
        //     // verifica se a rota é condomino
        //     // verifica se é condomino
        //     if ( in_array($rota_atual[1],$regras_validacao['ROTAS_CONDOMINIAIS']) && $autorizacao['is_condomino']  ) {
        //         // confere se esta correto
        //         if (!isset($rotas_invertidas[$rota_atual[1]])) {
        //             throw new Exception("Rota não mapeada.");
        //         }

        //         // verifica se o usuario tem a permissão para esta sub rota em especifico
        //         // $rota_atual[1]

        //         // Verifica esta permissão
        //         $indexRota = 1;
        //         if (!isset($regras_validacao['SUB_ROTAS_CONDOMINIAIS'][$rota_atual[$indexRota]])) {
        //             throw new \Exception("Sub rota não mapeada.", 500);
        //         }

        //         $sub_atual = $regras_validacao['SUB_ROTAS_CONDOMINIAIS'][$rota_atual[$indexRota]];

        //         do {

        //             $continuar = false;

        //             if (!isset($rota_atual[$indexRota + 1])) {

        //                 if (in_array($metodo,$sub_atual['metodo'])) {
        //                     // Rota valida
        //                     $valido = true;
        //                     continue 2;
        //                 }else{
        //                     // Rota invalida
        //                     $mensagens[] = "autorizacao [id] => (".$autorizacao['id'].") não te permite fazer interação com esse tipo de dado.";
        //                 }

        //             }else if (is_numeric($rota_atual[$indexRota + 1])) {

        //                 if (in_array($metodo,$sub_atual['metodo'])) {
        //                     // Rota valida
        //                     $valido = true;
        //                     continue 2;
        //                 }else{
        //                     // Rota invalida
        //                     $mensagens[] = "autorizacao [id] => (".$autorizacao['id'].") não te permite fazer interação com esse tipo de dado.";
        //                 }

        //             }else{

        //                 if (!isset($sub_atual['sub'][$rota_atual[$indexRota + 1]])) {
        //                     $mensagens[] = "autorizacao [id] => (".$autorizacao['id'].") não te permite fazer interação com esse tipo de dado.";
        //                 }else{

        //                     $indexRota++;
        //                     $sub_atual = $sub_atual['sub'][$rota_atual[$indexRota]];
        //                     $continuar = true;
        //                 }
        //             }

        //         } while ( $continuar );

        //     }

        //     // validar horario
        //     if (is_array($autorizacao['horarios'])) {
        //         // pode usar essa semana
        //         if (!isset($autorizacao['horarios'][$dia_semana])) {
        //             $mensagens[] = "autorizacao [id] => (".$autorizacao['id'].") não te permite acessar o sistema hoje.";
        //             continue;
        //         }

        //         $horario_valido = false;

        //         foreach ($autorizacao['horarios'][$dia_semana] as $periodo) {

        //             $inicio = strtotime($periodo[0]);
        //             $fim = strtotime($periodo[1]);

        //             if ( $inicio <= $hora_atual && $fim >= $hora_atual ) {
        //                 $horario_valido = true;
        //             }

        //         }
        //         if (!$horario_valido) {
        //             $mensagens[] = "autorizacao [id] => (".$autorizacao['id'].") não te permite acessar o sistema agora.";
        //             continue;
        //         }
        //     }

        //     $rotas_invertidas = array_flip($regras_validacao['ROTAS_COLABORATIVAS']);
        //     $rotas_totalmente_permitidas = array_filter($regras_validacao['ROTAS_COLABORATIVAS'], function($key){
        //         return is_numeric($key);
        //     }, ARRAY_FILTER_USE_KEY);

        //     // valida se a rota é validada
        //     // verifica se a rota é colaborativa
        //     // verifica se é colaborador
        //     if ( in_array($rota_atual[1],$regras_validacao['ROTAS_COLABORATIVAS']) && $autorizacao['is_colaborador']  ) {
        //         // confere se esta correto
        //         if (!isset($rotas_invertidas[$rota_atual[1]])) {
        //             throw new Exception("Erro de nivel 5");
        //             ;
        //         }

        //         // verifica se esta rota esta permitida para todos os colaboradores
        //         if (in_array($rota_atual[1], $rotas_totalmente_permitidas)) {
        //             $valido = true;
        //             continue;
        //         }

        //         // verifica se o usuario tem a interação de menu referente a esta rota
        //         if (!isset($autorizacao['interacoes'][$rotas_invertidas[$rota_atual[1]]])) {
        //             $mensagens[] = "autorizacao [id] => (".$autorizacao['id'].")$rota_atual[1]  não te permite fazer interação com esse tipo de dado.".json_encode($rotas_invertidas);
        //             continue;
        //         }

        //         $interacao_atual = $autorizacao['interacoes'][$rotas_invertidas[$rota_atual[1]]];

        //         if (!$interacao_atual) {
        //             $mensagens[] = "autorizacao [id] => (".$autorizacao['id'].") ta com erro nas interacoes.";
        //             continue;
        //         }

        //         $contem_interacao_correta = false;

        //         switch ($metodo) {
        //             case 'GET':
        //                 $contem_interacao_correta = in_array("visualizar", $interacao_atual);
        //                 break;
        //             case 'POST':
        //                 $contem_interacao_correta = in_array("adicionar", $interacao_atual);
        //                 break;
        //             case 'PATCH':
        //                 $contem_interacao_correta = in_array("editar", $interacao_atual);
        //                 break;
        //             case "DEL":
        //                 $contem_interacao_correta = in_array("excluir", $interacao_atual);
        //                 break;
        //             default:
        //                 $contem_interacao_correta = true;
        //         }

        //         if (!$contem_interacao_correta) {
        //             $mensagens[] = "autorizacao [id] => (".$autorizacao['id'].") não te permite fazer essa interação com esse tipo de dado. ronaldo de calcinha";
        //             continue;
        //         }
        //     }

        //     $valido = true;

        // }

        if ($valido) {
            return true;
        }else{
            return $mensagens;
        }

    }


    /**
    * lida com os erros e respostas de erros da api para aplicação
    *
    * @param $erro;
    *
    * @return $responceInstace;
    */
    public function errorHandle($e,$detalhe = ""){

    $controller = new Controller();

    return $controller->errorHandle($e,json_encode($detalhe));

    }

    /**
    *
    * traduz os dias da semana de ingles para portugues
    *
    */
    private function diaSemanaPortugues(){
        switch (date("l")) {
            case 'Monday':
                return 2;
                break;
            case 'Tuesday':
                return 3;
                break;
            case 'Wednesday':
                return 4;
                break;
            case 'Thursday':
                return 5;
                break;
            case 'Friday':
                return 6;
                break;
            case 'Saturday':
                return 7;
                break;
            case 'Sunday':
                return 1;
                break;
        }
        return null;
    }

}
