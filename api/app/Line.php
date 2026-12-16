<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Line extends Model
{

    const TABELA = 'lines';
    const CAMPOS = ['id',"type",'font',"color","direction",'text',"title",'size','order',"borderTop","borderRight",'borderBottom','borderLeft','document_id','group_id','updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
        "group" => "App\Group",
        "document" => "App\Document",
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        "type",
        'font',
        "color",
        "direction",
        'text',
        "title",
        'size',
        'order',
        "borderTop",
        "borderRight",
        'borderBottom',
        'borderLeft',
        'document_id',
        'group_id'
    ];

    public function document(){
        return $this->belongsTo('App\Document');
    }

    public function group(){
        return $this->belongsTo('App\Group');
    }
}
