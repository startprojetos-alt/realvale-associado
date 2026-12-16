<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\Claim;

class ClaimSchema extends BaseSchema
{

    protected $selfSubUrl   = '/claims';

    public function getId($claim): ?string
    {
        return $claim->id;
    }

    public function getType(): string
    {
        return 'claims';
    }


    public function getAttributes($claim): iterable
    {
        $retorno = [];

        $campos = Claim::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $claim->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($claim): iterable
    {
        $retorno = [];

        foreach (Claim::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($claim->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $claim->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(Claim::LISTA_RELACIONAMENTOS_MODEL);
    }
}
