<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\ClaimImage;

class ClaimImageSchema extends BaseSchema
{

    protected $selfSubUrl   = '/claim_images';

    public function getId($claim_images): ?string
    {
        return $claim_images->id;
    }

    public function getType(): string
    {
        return 'claim_images';
    }


    public function getAttributes($claim_images): iterable
    {
        $retorno = [];

        $campos = ClaimImage::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $claim_images->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($claim_images): iterable
    {
        $retorno = [];

        foreach (ClaimImage::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($claim_images->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $claim_images->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(ClaimImage::LISTA_RELACIONAMENTOS_MODEL);
    }
}
