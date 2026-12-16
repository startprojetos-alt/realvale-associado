<?php

namespace App\Services;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\MessageBag;

use Exception;

class validatorService
{
    public function __construct($values,$rules,$mensagens)
    {
        $this->parse($values,$rules,$mensagens);
    }

    /**
    *
    *
    */
    private function parse($values,$rules,$mensagens){
        // var_dump($rules);
        // print_r($values);
        // print_r($rules);
        // print_r($mensagens);
        $validator = Validator::make($values,$rules,$mensagens);

        $this->validator = $validator;
        $this->rules = $rules;
        $this->values = $values;
    }

    /**
    *
    * instancia do validator
    * Illuminate\Support\Facades\Validator
    *
    */
    public $validator = null;

    /**
    *
    * regras de validação
    *
    */
    public $rules = null;

    /**
    *
    * valores a serem validados
    *
    */
    public $values = null;

    /**
    *
    * performa a função de validação
    *
    */
    public function validate(){
        if ($this->validator->fails()) {
            return false;
        }else{
            return true;
        }
    }

    /**
    *
    * retorna a instancia de exeption
    *
    */
    public function getErrors(string $model = null){
        $exeption = new ValidationException($this->validator,$model);

        $campos = $exeption->errors();
        $modelname = $exeption->getResponse();

        $error = [
            "errors" => [],
        ];

        $i = 0;

        foreach ($campos as $campo => $string) {

            // s_log("string");
            // s_log($string);

            // s_log("campo");
            // s_log($campo);

            $error['errors'][$i] = $string[0];;
            $i++;
        }

        return $error;
    }

}
