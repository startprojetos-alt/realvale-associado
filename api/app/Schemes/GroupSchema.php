<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\Group;

class GroupSchema extends BaseSchema
{

    protected $selfSubUrl   = '/groups';

    public function getId($groups): ?string
    {
        return $groups->id;
    }

    public function getType(): string
    {
        return 'groups';
    }


    public function getAttributes($groups): iterable
    {
        $retorno = [];

        $campos = Group::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $groups->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($groups): iterable
    {
        $retorno = [];

        foreach (Group::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($groups->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $groups->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(Group::LISTA_RELACIONAMENTOS_MODEL);
    }
}
