<?php

namespace App;

use Illuminate\Support\Facades\Cache;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Facades\Validator;

use Illuminate\Validation\Rule;
use Laravel\Passport\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

use Illuminate\Support\Facades\Config;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    const TABELA = 'users';
    const CAMPOS = ['id','name','document','birth_date','telephone','email','status','accession','payment_form','day_time','password','signature','image','per_page','address_id','cooperative_id','manager_id',"value_payment_accession","format_payment_residual","value_payment_residual","value_payment_accession_manager","format_payment_residual_manager","value_payment_residual_manager",'updated_at','created_at'];

    const LISTA_RELACIONAMENTOS_MODEL = [
        'address'       => 'App\Address',
        'vehicles'      => 'App\Vehicle',
        'accounts'       => 'App\Account',
        'cooperative'   => 'App\Cooperative',
        'permissions'   => 'App\Permission',
        'prices'        => 'App\Price',
        'regional'        => 'App\Regional',
        'regionals'        => 'App\Regional',
        'manager'        => 'App\User',
        'cooperatives'        => 'App\Cooperative',
    ];

    protected $table = self::TABELA;

    protected $fillable = [
        'name',
        'document',
        'birth_date',
        'telephone',
        'email',
        'status',
        'accession',
        'payment_form',
        'day_time',
        'password',
        'signature',
        'image',
        'per_page',
        'value_payment_accession',
        'format_payment_residual',
        'value_payment_residual',
        'value_payment_accession_manager',
        'format_payment_residual_manager',
        'value_payment_residual_manager',
        // 'permission_id',
        'address_id',
        'cooperative_id',
        'manager_id',
        'regional_id'
    ];

    public function address(){
        return $this->belongsTo('App\Address');
    }
    
    public function vehicles(){
        return $this->hasMany('App\Vehicle');
    }
    
    public function accounts(){
        return $this->hasMany('App\Account');
    }

    public function cooperative(){
        return $this->belongsTo('App\Cooperative');
    }

    public function regional(){
        return $this->belongsTo('App\Regional');
    }

    public function manager(){
        return $this->belongsTo('App\User');
    }
    
    public function prices(){
        return $this->hasMany('App\Price');
    }
    
    public function permissions(){
        return $this->belongsToMany('App\Permission','users_permissions');
    }

    public function cooperatives(){
        return $this->belongsToMany('App\Cooperative','users_cooperatives');
    }

    public function regionals(){
        return $this->belongsToMany('App\Regional','users_regionals');
    }

    public function pegaPermissoes($debug = false){
        $is_administrador = false;
        $is_associado = false;
        $is_consultor = false;
        $is_funcionario = false;
        $is_gerente = false;

        foreach ($this->permissions as $permission) {
            switch ($permission->type) {
                case 'administrador':
                    $is_administrador = true;
                break;
                case 'associado':
                    $is_associado = true;
                break;
                case 'consultor':
                    $is_consultor = true;
                break;
                case 'funcionario':
                    $is_funcionário = true;
                break;
                case 'gerente':
                    $is_gerente = true;
                break;
            }
        }

        return [
            'is_administrador' => $is_administrador,
            'is_associado' => $is_associado,
            'is_consultor' => $is_consultor,
            'is_funcionario' => $is_funcionario,
            'is_gerente' => $is_gerente,
          ];
    }

    public function atualizarCacheSessao($debug = false){
        // carrega o usuario e suas autorizações com os dados nessesarios
    
        $this->load(['permissions:'.getCampos(Permission::class,true)]);
    
        $permissions = [];
    
        // gera o objeto autorização a ser salvo
        foreach ($this->permissions as $permission) {
            $is_administrador = false;
            $is_associado = false;
            $is_consultor = false;
            $is_funcionário = false;
            $is_gerente = false;
            switch ($permission->type) {
                case 'administrador':
                    $is_administrador = true;
                break;
                case 'associado':
                    $is_associado = true;
                break;
                case 'consultor':
                    $is_consultor = true;
                break;
                case 'funcionário':
                    $is_funcionário = true;
                break;
                case 'gerente':
                    $is_gerente = true;
                break;
            }
            $permissions[] = [
                "id" => $permission->id,
                'is_administrador' => $is_administrador,
                'is_associado' => $is_associado,
                'is_consultor' => $is_consultor,
                'is_funcionário' => $is_funcionário,
                'is_gerente' => $is_gerente,
              ];
        }
    
        $usuario_para_salvar = [
          'id' => $this->id,
          'permissions' => $permissions
        ];
    
        Cache::put('user_data_'.$this->id,$usuario_para_salvar);
        return $usuario_para_salvar;
    }
      
    
    public function buscarDadosCache($debug = false){
        // if (!Cache::has('usuario_data_'.$this->id)) {
        //   $this->atualizarCacheSessao();
        // }
        // return Cache::get('usuario_data_'.$this->id);
        return $this->atualizarCacheSessao($debug);
    }
    
    /**
     *
    * retorna se o usuario atual deve ser atualiado;
    *
    **/
    public function should_update(){
        if (!Cache::has('should_update_'.$this->id)) {
        Cache::put('should_update_'.$this->id,true);
        }
        return Cache::get('should_update_'.$this->id);
    }

    /**
     *
    * altera o valor de atualização do usuario que deve ser atualizado
    *
    **/
    public function change_should_update($value){
        Cache::put('should_update_'.$this->id,$value);
    }

}
