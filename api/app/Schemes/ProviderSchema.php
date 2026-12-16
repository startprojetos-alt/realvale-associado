<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\Provider;

class ProviderSchema extends BaseSchema
{

    protected $selfSubUrl   = '/providers';

    public function getId($provider): ?string
    {
        return $provider->id;
    }

    public function getType(): string
    {
        return 'providers';
    }


    public function getAttributes($provider): iterable
    {
        $retorno = [];

        $campos = Provider::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $provider->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($provider): iterable
    {
        $retorno = [];

        foreach (Provider::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($provider->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $provider->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(Provider::LISTA_RELACIONAMENTOS_MODEL);
    }
}
