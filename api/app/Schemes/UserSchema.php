<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\User;

class UserSchema extends BaseSchema
{

    protected $selfSubUrl   = '/users';

    public function getId($user): ?string
    {
        return $user->id;
    }

    public function getType(): string
    {
        return 'users';
    }


    public function getAttributes($user): iterable
    {
        $retorno = [];

        $campos = User::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $user->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($user): iterable
    {
        $retorno = [];

        foreach (User::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($user->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $user->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(User::LISTA_RELACIONAMENTOS_MODEL);
    }
}
