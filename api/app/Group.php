<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Group extends Model
{

    const TABELA = 'groups';
    const CAMPOS = ['id',"name",/*'document_id',*/'updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
        // "document" => "App\Document",
        "lines" => "App\Line"
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        "name",
        // 'document_id'
    ];

    // public function document(){
    //     return $this->belongsTo('App\Document');
    // }

    public function lines()
    {
        return $this->hasMany('App\Line');
    }
}
