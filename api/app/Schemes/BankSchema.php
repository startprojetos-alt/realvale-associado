<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\Bank;

class BankSchema extends BaseSchema
{

    protected $selfSubUrl   = '/banks';

    public function getId($bank): ?string
    {
        return $bank->id;
    }

    public function getType(): string
    {
        return 'banks';
    }


    public function getAttributes($bank): iterable
    {
        $retorno = [];

        $campos = Bank::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $bank->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($bank): iterable
    {
        $retorno = [];

        foreach (Bank::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($bank->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $bank->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(Bank::LISTA_RELACIONAMENTOS_MODEL);
    }
}
