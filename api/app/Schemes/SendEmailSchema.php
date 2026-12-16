<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\SendEmail;

class SendEmailSchema extends BaseSchema
{

    protected $selfSubUrl   = '/send_emails';

    public function getId($send_email): ?string
    {
        return $send_email->id;
    }

    public function getType(): string
    {
        return 'send_emails';
    }


    public function getAttributes($send_email): iterable
    {
        $retorno = [];

        $campos = SendEmail::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $send_email->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($send_email): iterable
    {
        $retorno = [];

        foreach (SendEmail::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($send_email->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $send_email->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(SendEmail::LISTA_RELACIONAMENTOS_MODEL);
    }
}
