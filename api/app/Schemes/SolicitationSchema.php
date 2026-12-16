<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\Solicitation;

class SolicitationSchema extends BaseSchema
{

    protected $selfSubUrl   = '/solicitations';

    public function getId($solicitation): ?string
    {
        return $solicitation->id;
    }

    public function getType(): string
    {
        return 'solicitations';
    }


    public function getAttributes($solicitation): iterable
    {
        $retorno = [];

        $campos = Solicitation::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $solicitation->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($solicitation): iterable
    {
        $retorno = [];

        foreach (Solicitation::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($solicitation->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $solicitation->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(Solicitation::LISTA_RELACIONAMENTOS_MODEL);
    }
}
