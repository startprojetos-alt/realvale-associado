<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\Price;

class PriceSchema extends BaseSchema
{

    protected $selfSubUrl   = '/prices';

    public function getId($price): ?string
    {
        return $price->id;
    }

    public function getType(): string
    {
        return 'prices';
    }


    public function getAttributes($price): iterable
    {
        $retorno = [];

        $campos = Price::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $price->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($price): iterable
    {
        $retorno = [];

        foreach (Price::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($price->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $price->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(Price::LISTA_RELACIONAMENTOS_MODEL);
    }
}
