<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\PriceTable;

class PriceTableSchema extends BaseSchema
{

    protected $selfSubUrl   = '/PriceTables';

    public function getId($price_list): ?string
    {
        return $price_list->id;
    }

    public function getType(): string
    {
        return 'PriceTables';
    }


    public function getAttributes($price_list): iterable
    {
        $retorno = [];

        $campos = PriceTable::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $price_list->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($price_list): iterable
    {
        $retorno = [];

        foreach (PriceTable::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($price_list->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $price_list->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(PriceTable::LISTA_RELACIONAMENTOS_MODEL);
    }
}
