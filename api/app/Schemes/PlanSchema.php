<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\Plan;

class PlanSchema extends BaseSchema
{

    protected $selfSubUrl   = '/plans';

    public function getId($plan): ?string
    {
        return $plan->id;
    }

    public function getType(): string
    {
        return 'plans';
    }


    public function getAttributes($plan): iterable
    {
        $retorno = [];

        $campos = Plan::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $plan->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($plan): iterable
    {
        $retorno = [];

        foreach (Plan::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($plan->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $plan->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(Plan::LISTA_RELACIONAMENTOS_MODEL);
    }
}
