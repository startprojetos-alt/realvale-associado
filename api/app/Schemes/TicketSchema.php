<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\Ticket;

class TicketSchema extends BaseSchema
{

    protected $selfSubUrl   = '/tickets';

    public function getId($ticket): ?string
    {
        return $ticket->id;
    }

    public function getType(): string
    {
        return 'tickets';
    }


    public function getAttributes($ticket): iterable
    {
        $retorno = [];

        $campos = Ticket::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $ticket->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($ticket): iterable
    {
        $retorno = [];

        foreach (Ticket::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($ticket->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $ticket->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(Ticket::LISTA_RELACIONAMENTOS_MODEL);
    }
}
