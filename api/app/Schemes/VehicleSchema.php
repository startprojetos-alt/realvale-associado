<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\Vehicle;

class VehicleSchema extends BaseSchema
{

    protected $selfSubUrl   = '/vehicles';

    public function getId($vehicle): ?string
    {
        return $vehicle->id;
    }

    public function getType(): string
    {
        return 'vehicles';
    }


    public function getAttributes($vehicle): iterable
    {
        $retorno = [];

        $campos = Vehicle::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $vehicle->{$campo};
            
        }
        $retorno['valor'] = $vehicle->valor;
        return $retorno;
    }

    public function getRelationships($vehicle): iterable
    {
        $retorno = [];

        foreach (Vehicle::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($vehicle->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $vehicle->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(Vehicle::LISTA_RELACIONAMENTOS_MODEL);
    }
}
