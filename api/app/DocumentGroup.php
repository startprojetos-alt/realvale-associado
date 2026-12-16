<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DocumentGroup extends Model
{

    const TABELA = 'document_group';
    const CAMPOS = ['id',"order",'document_id','group_id','updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
        "document" => "App\Document",
        "group" => "App\Group"
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        "order",
        // 'document_id'
    ];

    public function document(){
        return $this->belongsTo('App\Document');
    }

    public function group(){
        return $this->belongsTo('App\Group');
    }
}
