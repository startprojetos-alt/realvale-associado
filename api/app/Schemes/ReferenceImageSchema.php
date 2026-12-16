<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\ReferenceImage;

class ReferenceImageSchema extends BaseSchema
{

    protected $selfSubUrl   = '/reference_images';

    public function getId($reference_image): ?string
    {
        return $reference_image->id;
    }

    public function getType(): string
    {
        return 'reference_images';
    }


    public function getAttributes($reference_image): iterable
    {
        $retorno = [];

        $campos = ReferenceImage::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $reference_image->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($reference_image): iterable
    {
        $retorno = [];

        foreach (ReferenceImage::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($reference_image->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $reference_image->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(ReferenceImage::LISTA_RELACIONAMENTOS_MODEL);
    }
}
