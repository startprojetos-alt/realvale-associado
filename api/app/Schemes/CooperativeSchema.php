<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\Cooperative;

class CooperativeSchema extends BaseSchema
{

    protected $selfSubUrl   = '/cooperatives';

    public function getId($cooperative): ?string
    {
        return $cooperative->id;
    }

    public function getType(): string
    {
        return 'cooperatives';
    }


    public function getAttributes($cooperative): iterable
    {
        $retorno = [];

        $campos = Cooperative::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $cooperative->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($cooperative): iterable
    {
        $retorno = [];

        foreach (Cooperative::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($cooperative->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $cooperative->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(Cooperative::LISTA_RELACIONAMENTOS_MODEL);
    }
}
