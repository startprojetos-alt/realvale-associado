<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\Permission;

class PermissionSchema extends BaseSchema
{

    protected $selfSubUrl   = '/permissions';

    public function getId($permission): ?string
    {
        return $permission->id;
    }

    public function getType(): string
    {
        return 'permissions';
    }


    public function getAttributes($permission): iterable
    {
        $retorno = [];

        $campos = Permission::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $permission->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($permission): iterable
    {
        $retorno = [];

        foreach (Permission::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($permission->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $permission->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(Permission::LISTA_RELACIONAMENTOS_MODEL);
    }
}
