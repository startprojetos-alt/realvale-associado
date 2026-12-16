<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\ReferenceAudio;

class ReferenceAudioSchema extends BaseSchema
{

    protected $selfSubUrl   = '/reference_audios';

    public function getId($reference_audios): ?string
    {
        return $reference_audios->id;
    }

    public function getType(): string
    {
        return 'reference_audios';
    }


    public function getAttributes($reference_audios): iterable
    {
        $retorno = [];

        $campos = ReferenceAudio::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $reference_audios->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($reference_audios): iterable
    {
        $retorno = [];

        foreach (ReferenceAudio::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($reference_audios->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $reference_audios->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(ReferenceAudio::LISTA_RELACIONAMENTOS_MODEL);
    }
}
