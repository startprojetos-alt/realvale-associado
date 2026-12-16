<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\shipmentConect;

class ShipmentConectSchema extends BaseSchema
{

    protected $selfSubUrl   = '/shipmentConects';

    public function getId($shipment): ?string
    {
        return $shipment->id;
    }

    public function getType(): string
    {
        return 'shipmentConects';
    }


    public function getAttributes($shipment): iterable
    {
        $retorno = [];

        $campos = shipmentConect::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $shipment->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($shipment): iterable
    {
        $retorno = [];

        foreach (shipmentConect::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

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
