<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\ClaimAudio;

class ClaimAudioSchema extends BaseSchema
{

    protected $selfSubUrl   = '/claim_audios';

    public function getId($claim_audios): ?string
    {
        return $claim_audios->id;
    }

    public function getType(): string
    {
        return 'claim_audios';
    }


    public function getAttributes($claim_audios): iterable
    {
        $retorno = [];

        $campos = ClaimAudio::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $claim_audios->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($claim_audios): iterable
    {
        $retorno = [];

        foreach (ClaimAudio::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($claim_audios->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $claim_audios->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(ClaimAudio::LISTA_RELACIONAMENTOS_MODEL);
    }
}
