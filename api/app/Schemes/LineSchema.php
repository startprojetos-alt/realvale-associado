<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\Line;

class LineSchema extends BaseSchema
{

    protected $selfSubUrl   = '/lines';

    public function getId($lines): ?string
    {
        return $lines->id;
    }

    public function getType(): string
    {
        return 'lines';
    }


    public function getAttributes($lines): iterable
    {
        $retorno = [];

        $campos = Line::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $lines->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($lines): iterable
    {
        $retorno = [];

        foreach (Line::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($lines->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $lines->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(Line::LISTA_RELACIONAMENTOS_MODEL);
    }
}
