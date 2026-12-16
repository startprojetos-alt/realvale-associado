<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\ImageSurvey;

class ImageSurveySchema extends BaseSchema
{

    protected $selfSubUrl   = '/ImageSurveys';

    public function getId($ImageSurvey): ?string
    {
        return $ImageSurvey->id;
    }

    public function getType(): string
    {
        return 'ImageSurveys';
    }


    public function getAttributes($ImageSurvey): iterable
    {
        $retorno = [];

        $campos = ImageSurvey::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $ImageSurvey->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($ImageSurvey): iterable
    {
        $retorno = [];

        foreach (ImageSurvey::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($ImageSurvey->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $ImageSurvey->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(ImageSurvey::LISTA_RELACIONAMENTOS_MODEL);
    }
}
