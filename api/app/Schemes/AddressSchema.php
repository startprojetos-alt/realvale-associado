<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\Address;

class AddressSchema extends BaseSchema
{

    protected $selfSubUrl   = '/addresses';

    public function getId($address): ?string
    {
        return $address->id;
    }

    public function getType(): string
    {
        return 'addresses';
    }


    public function getAttributes($address): iterable
    {
        $retorno = [];

        $campos = Address::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $address->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($address): iterable
    {
        $retorno = [];

        foreach (Address::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($address->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $address->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(Address::LISTA_RELACIONAMENTOS_MODEL);
    }
}
