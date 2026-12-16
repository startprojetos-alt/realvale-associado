<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\Event;

class EventSchema extends BaseSchema
{

    protected $selfSubUrl   = '/events';

    public function getId($event): ?string
    {
        return $event->id;
    }

    public function getType(): string
    {
        return 'events';
    }


    public function getAttributes($event): iterable
    {
        $retorno = [];

        $campos = Event::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $event->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($event): iterable
    {
        $retorno = [];

        foreach (Event::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($event->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $event->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(Event::LISTA_RELACIONAMENTOS_MODEL);
    }
}
