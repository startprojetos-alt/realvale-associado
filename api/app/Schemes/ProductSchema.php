<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\Product;

class ProductSchema extends BaseSchema
{

    protected $selfSubUrl   = '/products';

    public function getId($product): ?string
    {
        return $product->id;
    }

    public function getType(): string
    {
        return 'products';
    }


    public function getAttributes($product): iterable
    {
        $retorno = [];

        $campos = Product::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $product->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($product): iterable
    {
        $retorno = [];

        foreach (Product::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($product->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $product->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(Product::LISTA_RELACIONAMENTOS_MODEL);
    }
}
