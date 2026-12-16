<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\State;

class StateSchema extends BaseSchema
{

    protected $selfSubUrl   = '/states';

    public function getId($state): ?string
    {
        return $state->id;
    }

    public function getType(): string
    {
        return 'states';
    }


    public function getAttributes($state): iterable
    {
        $retorno = [];

        $campos = State::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $state->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($state): iterable
    {
        $retorno = [];

        foreach (State::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($state->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $state->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(State::LISTA_RELACIONAMENTOS_MODEL);
    }
}
