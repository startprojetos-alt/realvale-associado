<?php

namespace App\Services;

use Neomerx\JsonApi\Encoder\Encoder;
use Illuminate\Http\Response;

use Exception;

class JsonApiResponseService
{

    /**
    *
    * encoder intanse
    *
    */
    public $encoder;


    /**
    *
    * model que será retornado
    *
    */
    private $model;


    public function __construct($data)
    {
        $this->parse($data);
    }

    /**
    *
    * inicia o serviço
    *
    */
    private function parse($data){

        $encoder_alias = [];

        $include = $data["include"];
        $meta = $data["meta"];
        $model = $data["model"];
        // buscar todos os schemes criados
        $schemes_directory = app_path("Schemes");
        $schemes = array_diff(scandir($schemes_directory), array('..', '.'));

        foreach ($schemes as $scheme) {
            // buscar seus dados models
            $model_alias = str_replace("\Schemes", "", str_replace("Schema", "", $scheme));
            $encoder_alias[str_replace(".php","","App\\".$model_alias)] = str_replace(".php","" , "App\\Schemes\\".$scheme);
        }

        $encoder = Encoder::instance($encoder_alias);

        $this->encoder = $encoder;

        if ($include) {
            $encoder->withIncludedPaths($include);
        }

        if ($meta) {
            $encoder->withMeta($meta);
        }

        $this->model = $model;

    }


    /**
    *
    * gera a resposta propriamente dita
    *
    */
    public function getResponse(){
        return $this->encoder->encodeData($this->model);
    }

}
