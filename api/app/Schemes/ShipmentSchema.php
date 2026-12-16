<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\Shipment;

class ShipmentSchema extends BaseSchema
{

    protected $selfSubUrl   = '/shipments';

    public function getId($shipment): ?string
    {
        return $shipment->id;
    }

    public function getType(): string
    {
        return 'shipments';
    }


    public function getAttributes($shipment): iterable
    {
        $retorno = [];

        $campos = Shipment::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $shipment->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($shipment): iterable
    {
        $retorno = [];

        foreach (Shipment::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($shipment->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $shipment->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(Shipment::LISTA_RELACIONAMENTOS_MODEL);
    }
}
