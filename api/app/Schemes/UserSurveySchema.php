<?php

namespace App\Schemes;

use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

use App\UserSurvey;

class UserSurveySchema extends BaseSchema
{

    protected $selfSubUrl   = '/users_surveys';

    public function getId($user_survey): ?string
    {
        return $user_survey->id;
    }

    public function getType(): string
    {
        return 'users_surveys';
    }


    public function getAttributes($user_survey): iterable
    {
        $retorno = [];

        $campos = UserSurvey::CAMPOS;

        unset($campos[array_search("id",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $user_survey->{$campo};

        }
        return $retorno;
    }

    public function getRelationships($user_survey): iterable
    {
        $retorno = [];

        foreach (UserSurvey::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($user_survey->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $user_survey->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(UserSurvey::LISTA_RELACIONAMENTOS_MODEL);
    }
}
