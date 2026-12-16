<?php

namespace App\Services;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Access\AuthorizationException;

use Illuminate\Validation\ValidationException;


use Illuminate\Database\QueryException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\Eloquent\JsonEncodingException;
use Illuminate\Database\Eloquent\RelationNotFoundException;

use Symfony\Component\HttpKernel\Exception\HttpException;
use Illuminate\Http\Exceptions\HttpResponseException;

use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use Neomerx\JsonApi\Schema\Error;
use Neomerx\JsonApi\Encoder\Encoder;
use Neomerx\JsonApi\Schema\ErrorCollection;
use Neomerx\JsonApi\Schema\Link;

use App\Mail\ExeptionReporterMail;

use Exception;

use ErrorException;

class JsonApiErrorService
{

    const QUERY_EXEPTION_FK_CONSTRAINT_FAIL_START_MESSAGE = "Cannot delete or update a parent row: a foreign key constraint fails ";

    protected $id;//  id unico do erro com gerado pelo timestamp
    protected $link = null; // links do model com erro
    public $status = 500; // código do status da request HTTP
    protected $code; // código gerado para controle interno
    protected $title; // mensagem escrita de forma legível sobre o problema para o usuário final
    protected $detail;// mensagem com mais informações para o desenvolvedor achar o erro
    protected $source;  // Origem do erro, pode ser um model ou um link

    private  $errors;

    public function __construct(Exception $e,$status = 500,$detalhes = null)
    {
        return $this->parse($e,$status,$detalhes);
    }

    private function parse($e,$status,$detalhes){

        $this->status = $status;

        $exceptionData = [
            "id" => uniqid(),
            "title" => null,
            "detail" => null,
            "links" => null,
            "status" => $status,
            'code' => $e->getMessage(),
            "source" => array(
                "original_code" => $e->getMessage(),
                "exeptionType" => get_class($e),
                "file" => $e->getFile(),
                "line" => $e->getLine(),
            )

        ];

        if (error_code_exist(explode("#",$e->getMessage())[0])) {
            $exceptionData['code'] = $e->getMessage();
            $exceptionData['title'] = error_mensage($exceptionData['code']);
        }

        if ($detalhes) {
            $exceptionData['detail'] = $detalhes;
        }

        $erros = [];

        switch (get_class($e)) {

            case HttpException::class:
                break;
            case Exception::class:
                break;
            case HttpResponseException::class:
                // $exceptionData['source']['response'] = $e->getResponse();
                break;

            case ErrorException::class:
                $exceptionData['title'] = "Erro de execução.";
                $exceptionData['source']['trace'] = $e->getTraceAsString();
                break;

            case AuthorizationException::class:
                break;
            case AuthenticationException::class:
                $exceptionData['code'] = 'backEnd.validacao.autenticacao';
                $exceptionData['title'] = error_mensage($exceptionData['code']);
                $exceptionData['source']['guards'] = $e->guards();
                $exceptionData['links'][] = new Link(
                    false,
                    "https://laravel.com/api/5.7/Illuminate/Auth/AuthenticationException.html",
                    false
                );
                $exceptionData['links'][] = new Link(
                    false,
                    "https://github.com/laravel/framework/blob/5.7/src/Illuminate/Auth/AuthenticationException.php",
                    false
                );

                break;
            case ModelNotFoundException::class:
                $exceptionData['links'][] = new Link(
                    false,
                    "https://laravel.com/api/5.8/Illuminate/Database/Eloquent/ModelNotFoundException.html",
                    false
                );
                $exceptionData['links'][] = new Link(
                    false,
                    "https://laravel.com/docs/5.8/eloquent#retrieving-single-models",
                    false
                );

                $modelName = strtolower( str_replace('App\\', '', $e->getModel()) );

                if ($modelName) {
                    $exceptionData['code'] = "backEnd.erro." .$modelName. ".ausente";
                }else{
                    $exceptionData['code'] = "backEnd.model.ausente";
                }

                $exceptionData['source']['model'] = $e->getModel();
                $exceptionData['source']['modelname'] = $modelName;
                $exceptionData['source']['ids'] = $e->getIds();

                $this->status = 404;

                break;

            case QueryException::class:
                // https://dev.mysql.com/doc/refman/8.0/en/server-error-reference.html
                $exceptionData['code'] = "backEnd.erro.model.bancodedados";
                $exceptionData['title'] = error_mensage($exceptionData['code']);
                $exceptionData['links'][] = new Link(
                    false,
                    "https://laravel.com/api/5.7/Illuminate/Database/QueryException.html",
                    false
                );
                $exceptionData['links'][] = new Link(
                    false,
                    "https://laravel.com/docs/5.8/eloquent",
                    false
                );
                $exceptionData['source']['sql'] = $e->getSql();
                $exceptionData['source']['valores'] = $e->getBindings();

                // if (isset($e->errorInfo) && isset($e->errorInfo[1])) {

                //     $exeptionType = $e->errorInfo[1];

                //     switch ($exeptionType) {
                //         case 1451:// Fk constraint

                //             $errorMensage = $e->errorInfo[2];

                //             $errorMensage = str_replace(self::QUERY_EXEPTION_FK_CONSTRAINT_FAIL_START_MESSAGE, "", $errorMensage);

                //             $exceptionData['source']['model'] = $errorMensage;
                //             break;
                //     }
                // }

                break;
            case JsonEncodingException::class:
                $exceptionData['source']['formodel'] = $e->forModel();
                $exceptionData['source']['forattribute'] = $e->forAttribute();

                break;
            case RelationNotFoundException::class:

                break;

            case ValidationException::class:

                $campos = $e->errors();
                $modelname = $e->getResponse();

                if (!$modelname) {
                }
                $error = [];
                $error['errors'] = [];
                foreach ($campos as $campo => $string) {

                    $erro = new Error(
                        uniqid(),
                        null,
                        null,
                        $exceptionData['status'],
                        str_replace("model.validation", $modelname, $string[0]),
                        $modelname,
                        $campo
                    );

                    $error['errors'][] = json_decode(Encoder::instance([])->encodeError($erro))->errors[0];

                }

                $this->resposta = $error;
                return;
                break;

            default:
                // classe não definida.
                break;
        }

        mail_object_to_dev($exceptionData);

        if (env_production()) {
            $exceptionData['title'] = null;
            $exceptionData['detail'] = null;
            unset($exceptionData['source']['original_code']);
            unset($exceptionData['source']['exeptionType']);
            unset($exceptionData['source']['file']);
            unset($exceptionData['source']['line']);
        }

        $error = new Error(
            $exceptionData["id"],
            null,
            $exceptionData['links'],
            $exceptionData['status'],
            $exceptionData['code'],
            $exceptionData['title'],
            $exceptionData['detail'],
            $exceptionData['source']
        );


        $erros = Encoder::instance([])->encodeError($error);

        if (is_string($erros)) {
            $erros = json_decode($erros);
        }

        $this->resposta = $erros;
    }

    public function update($request, $response)
    {
        $this->link = $request->getUri()->__toString();
    }

    public function getErrors(){
        return $this->resposta;
    }

    public function setErrors($errors){
        $this->errors = $errors;
    }

    public function updateId($errors){
        $this->errors = $errors;
    }

    /**
     *
     * lida com o tipo de exeption
     *
     */
    private function handleExeption($exeption){
            s_log("erro ao gerar o erro");

            throw $exeption;

        try {

        } catch (Exception $e) {
            return $this->woopsHandle($e,$exeption);
        }
    }

    /**
     *
     * lida com o erro de criar a exeption
     *
     */
    private function woopsHandle(){
        return "mano, deu erro ao gerar o erro. sério.";
    }

}
