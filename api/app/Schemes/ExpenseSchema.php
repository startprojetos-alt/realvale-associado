<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\Expense;

class ExpenseSchema extends BaseSchema
{

    protected $selfSubUrl   = '/expenses';

    public function getId($expense): ?string
    {
        return $expense->id;
    }

    public function getType(): string
    {
        return 'expenses';
    }


    public function getAttributes($expense): iterable
    {
        $retorno = [];

        $campos = Expense::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $expense->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($expense): iterable
    {
        $retorno = [];

        foreach (Expense::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($expense->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $expense->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(Expense::LISTA_RELACIONAMENTOS_MODEL);
    }
}
