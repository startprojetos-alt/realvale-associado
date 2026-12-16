<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\Document;

class DocumentSchema extends BaseSchema
{

    protected $selfSubUrl   = '/documents';

    public function getId($documents): ?string
    {
        return $documents->id;
    }

    public function getType(): string
    {
        return 'documents';
    }


    public function getAttributes($documents): iterable
    {
        $retorno = [];

        $campos = Document::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $documents->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($documents): iterable
    {
        $retorno = [];

        foreach (Document::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($documents->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $documents->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(Document::LISTA_RELACIONAMENTOS_MODEL);
    }
}
