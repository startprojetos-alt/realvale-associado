<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\Balance;

class BalanceSchema extends BaseSchema
{

    protected $selfSubUrl   = '/balances';

    public function getId($balance): ?string
    {
        return $balance->id;
    }

    public function getType(): string
    {
        return 'balances';
    }


    public function getAttributes($balance): iterable
    {
        $retorno = [];

        $campos = Balance::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $balance->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($balance): iterable
    {
        $retorno = [];

        foreach (Balance::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($balance->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $balance->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(Balance::LISTA_RELACIONAMENTOS_MODEL);
    }
}
