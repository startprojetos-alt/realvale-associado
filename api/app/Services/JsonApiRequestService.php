<?php

namespace App\Services;

use Illuminate\Http\Request;

class JsonApiRequestService
{
    private  $id,
             $type,
             $attributes,
             $relationships,
             $included;

    public function __construct(Request $request)
    {
        $this->parse($request);
    }

    private function parse($request){
        $result = $request->all();
        if (!isset($result['data'])) {
            throw new \Exception("Não foi possivel localizar os dados da request, POST fora do padrão JAPI. ");
        }
        $data = $result['data'];
        $this->id = (isset($data['id'])) ? $data['id'] : null;
        $this->type = $data['type'];
        $this->attributes = $this->parseAttributes($data['attributes']);
        $this->relationships = (isset($data['relationships'])) ? $data['relationships'] : null;
        $this->included = (isset($result['included'])) ? $result['included'] : null;
    }

    private function parseAttributes($attributes){
        $newAttributes = array();
        foreach ($attributes as $attribute => $value ) {
            $new_key =  str_replace("-", "_", $attribute);
            switch ($attribute) {
                case 'true':
                    $newAttributes[$new_key] = 1;
                    break;

                case 'false':
                    $newAttributes[$new_key] = 0;
                    break;

                default:
                    $newAttributes[$new_key] = $value;
                    break;
            }
        }
        return $newAttributes;
    }

    public function getId(){
        return $this->id;
    }

    public function setId($id){
        $this->id = $id;
    }

    public function getType(){
        return $this->type;
    }

    public function setType($type){
        $this->type = $type;
    }

    public function getAttributes(){
        return $this->attributes;
    }

    public function setAttributes($attributes){
        $this->attributes = $attributes;
    }

    public function getRelationships(){
        return $this->relationships;
    }

    public function setRelationships($relationships){
        $this->relationships = $relationships;
    }

    public function getIncluded(){
        return $this->included;
    }

    public function setIncluded($included){
        $this->included = $included;
    }
}
