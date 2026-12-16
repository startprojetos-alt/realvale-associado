<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\Regional;

class RegionalSchema extends BaseSchema
{

    protected $selfSubUrl   = '/regional';

    public function getId($regional): ?string
    {
        return $regional->id;
    }

    public function getType(): string
    {
        return 'regional';
    }


    public function getAttributes($regional): iterable
    {
        $retorno = [];

        $campos = Regional::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $regional->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($regional): iterable
    {
        $retorno = [];

        foreach (Regional::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($regional->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $regional->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(Regional::LISTA_RELACIONAMENTOS_MODEL);
    }
}
