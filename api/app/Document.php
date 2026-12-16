<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{

    const TABELA = 'documents';
    const CAMPOS = ['id',"name",'description','type','status','updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
        // 'groups' => 'App\Group',
        'docGroups' => 'App\DocumentGroup',
        'lines' => 'App\Line'
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        "name",
        'description',
        'type',
        'status'
    ];
    
    // public function groups()
    // {
    //     return $this->belongsToMany('App\Group','document_group');
    // }
    
    public function docGroups()
    {
        return $this->hasMany('App\DocumentGroup');
    }
    
    public function lines()
    {
        return $this->hasMany('App\Line');
    }
}
