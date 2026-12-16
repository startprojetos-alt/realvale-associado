<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\GlobalConfigs;

class GlobalConfigsSchema extends BaseSchema
{

    protected $selfSubUrl   = '/globalConfigs';

    public function getId($globalConfigs): ?string
    {
        return $globalConfigs->id;
    }

    public function getType(): string
    {
        return 'globalConfigs';
    }


    public function getAttributes($globalConfigs): iterable
    {
        $retorno = [];

        $campos = GlobalConfigs::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $globalConfigs->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($globalConfigs): iterable
    {
        $retorno = [];

        foreach (GlobalConfigs::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($globalConfigs->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $globalConfigs->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(GlobalConfigs::LISTA_RELACIONAMENTOS_MODEL);
    }
}
