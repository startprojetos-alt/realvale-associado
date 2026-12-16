<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\History;

class HistorySchema extends BaseSchema
{

    protected $selfSubUrl   = '/histories';

    public function getId($history): ?string
    {
        return $history->id;
    }

    public function getType(): string
    {
        return 'historys';
    }


    public function getAttributes($history): iterable
    {
        $retorno = [];

        $campos = History::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $history->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($history): iterable
    {
        $retorno = [];

        foreach (History::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($history->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $history->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(History::LISTA_RELACIONAMENTOS_MODEL);
    }
}
