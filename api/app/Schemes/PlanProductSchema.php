<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\PlanProduct;

class PlanProductSchema extends BaseSchema
{

    protected $selfSubUrl   = '/plan-product';

    public function getId($plans_product): ?string
    {
        return $plans_product->id;
    }

    public function getType(): string
    {
        return 'plan-product';
    }


    public function getAttributes($plans_product): iterable
    {
        $retorno = [];

        $campos = PlanProduct::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $plans_product->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($plans_product): iterable
    {
        $retorno = [];

        foreach (PlanProduct::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($plans_product->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $plans_product->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(PlanProduct::LISTA_RELACIONAMENTOS_MODEL);
    }
}
