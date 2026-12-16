<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\Account;

class AccountSchema extends BaseSchema
{

    protected $selfSubUrl   = '/accounts';

    public function getId($account): ?string
    {
        return $account->id;
    }

    public function getType(): string
    {
        return 'accounts';
    }


    public function getAttributes($account): iterable
    {
        $retorno = [];

        $campos = Account::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $account->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($account): iterable
    {
        $retorno = [];

        foreach (Account::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($account->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $account->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(Account::LISTA_RELACIONAMENTOS_MODEL);
    }
}
