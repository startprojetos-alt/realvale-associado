<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\Automaker;

class AutomakerSchema extends BaseSchema
{

    protected $selfSubUrl   = '/automakers';

    public function getId($automaker): ?string
    {
        return $automaker->id;
    }

    public function getType(): string
    {
        return 'automakers';
    }


    public function getAttributes($automaker): iterable
    {
        $retorno = [];

        $campos = Automaker::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $automaker->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($automaker): iterable
    {
        $retorno = [];

        foreach (Automaker::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($automaker->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $automaker->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(Automaker::LISTA_RELACIONAMENTOS_MODEL);
    }
}
