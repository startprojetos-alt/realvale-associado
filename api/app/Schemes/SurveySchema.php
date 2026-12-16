<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\Survey;

class SurveySchema extends BaseSchema
{

    protected $selfSubUrl   = '/surveys';

    public function getId($survey): ?string
    {
        return $survey->id;
    }

    public function getType(): string
    {
        return 'surveys';
    }


    public function getAttributes($survey): iterable
    {
        $retorno = [];

        $campos = Survey::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $survey->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($survey): iterable
    {
        $retorno = [];

        foreach (Survey::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($survey->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $survey->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(Survey::LISTA_RELACIONAMENTOS_MODEL);
    }
}
