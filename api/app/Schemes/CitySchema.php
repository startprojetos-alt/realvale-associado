<?php

namespace App\Schemes;

// namespace app\Schemes;


/**
* este Schemes foi gerado altomaticamente pela função php artisan make:schemes
*
* schema serve para fazer a tradução dos dados do model em json api para que o ember possa entender e aceitar
*
* selfSubUrl // especifica a url que será utilizzada para gerar os includes
* getId // função para retornar o id do dado model
* getType // função para especificar o tipo de model que será enviado para o jsonapi
* getAttributes // função que faz o tratamento e retorna os dados para o jsonapi
* getRelationships // função que especifica como devem ser tratado os relacionamentos que serão retornados
* getIncludePaths // busca os possiveis includes que podem ser colocados como retorno
*
* by:tom4te
*
**/


// importação do sistema
use Neomerx\JsonApi\Schema\BaseSchema;
use Neomerx\JsonApi\Schema\Identifier;

// importa os models
use App\City;

class CitySchema extends BaseSchema
{

    protected $selfSubUrl   = '/cities';

    public function getType(): string
    {
        return 'cities';
    }


    public function getId($city): ?string
    {
        return $city->id;
    }

    public function getAttributes($city): iterable
    {
        $retorno = [];

        $campos = City::CAMPOS;

        unset($campos[array_search("id",$campos)]);
        // unset($campos[array_search("status",$campos)]);

        foreach ($campos as $campo) {

            $retorno[$campo] = $city->{$campo};

        }

        return $retorno;
    }

    public function getRelationships($city): iterable
    {
        $retorno = [];

        // self::RELATIONSHIP_DATA // index que define os dados de relacionamento que serão retornados
        // self::RELATIONSHIP_LINKS_SELF // retorna os links que caso o endereço remoto precise visualizar os dados
        // self::RELATIONSHIP_LINKS_RELATED // retorna o link dos outros relacionamentos


        foreach (City::LISTA_RELACIONAMENTOS_MODEL as $key => $value) {

            if ($city->relationLoaded($key)) {
                $retorno[$key] = [
                    self::RELATIONSHIP_DATA => $city->{$key},
                    self::RELATIONSHIP_LINKS_SELF    => false,
                    self::RELATIONSHIP_LINKS_RELATED => false
                ];
            }

        }

        return $retorno;
    }

    public function getIncludePaths()
    {
        return array_keys(City::LISTA_RELACIONAMENTOS_MODEL);
    }
}
