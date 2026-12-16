<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\RequestCollection;

class RequestCollectionSchema extends BaseSchema
{

    protected $selfSubUrl   = '/requests_collections';

    public function getId($request_collection): ?string
    {
        return $request_collection->id;
    }

    public function getType(): string
    {
        return 'requests_collections';
    }


    public function getAttributes($request_collection): iterable
    {
        $retorno = [];

        $campos = RequestCollection::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $request_collection->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($request_collection): iterable
    {
        $retorno = [];

        foreach (RequestCollection::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($request_collection->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $request_collection->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(RequestCollection::LISTA_RELACIONAMENTOS_MODEL);
    }
}
