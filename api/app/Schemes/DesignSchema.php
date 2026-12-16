<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\Design;

class DesignSchema extends BaseSchema
{

    protected $selfSubUrl   = '/designs';

    public function getId($design): ?string
    {
        return $design->id;
    }

    public function getType(): string
    {
        return 'designs';
    }


    public function getAttributes($design): iterable
    {
        $retorno = [];

        $campos = Design::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $design->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($design): iterable
    {
        $retorno = [];

        foreach (Design::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($design->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $design->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(Design::LISTA_RELACIONAMENTOS_MODEL);
    }
}
