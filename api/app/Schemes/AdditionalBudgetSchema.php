<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\AdditionalBudget;

class AdditionalBudgetSchema extends BaseSchema
{

    protected $selfSubUrl   = '/additional_budgets';

    public function getId($additional_budget): ?string
    {
        return $additional_budget->id;
    }

    public function getType(): string
    {
        return 'additional_budgets';
    }


    public function getAttributes($additional_budget): iterable
    {
        $retorno = [];

        $campos = AdditionalBudget::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $additional_budget->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($additional_budget): iterable
    {
        $retorno = [];

        foreach (AdditionalBudget::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($additional_budget->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $additional_budget->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(AdditionalBudget::LISTA_RELACIONAMENTOS_MODEL);
    }
}
