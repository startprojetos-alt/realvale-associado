<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\Table;

class TableSchema extends BaseSchema
{

    protected $selfSubUrl   = '/tables';

    public function getId($table): ?string
    {
        return $table->id;
    }

    public function getType(): string
    {
        return 'tables';
    }


    public function getAttributes($table): iterable
    {
        $retorno = [];

        $campos = Table::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $table->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($table): iterable
    {
        $retorno = [];

        foreach (Table::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($table->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $table->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(Table::LISTA_RELACIONAMENTOS_MODEL);
    }
}
