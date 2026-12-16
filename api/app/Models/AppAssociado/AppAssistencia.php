<?php

namespace App\Models\AppAssociado;

use Illuminate\Database\Eloquent\Model;

class AppAssistencia extends Model
{
    protected $table = 'app_assistencias';

    public const SERVICOS = ['Guincho / reboque', 'Bateria / pane elétrica', 'Troca de pneu', 'Chaveiro', 'Pane seca', 'Táxi / transporte'];
    public const STATUS = ['recebido', 'a_caminho', 'no_local', 'concluido', 'cancelado'];

    protected $fillable = [
        'protocolo', 'placa', 'servico', 'endereco', 'latitude', 'longitude', 'referencia', 'destino', 'status',
        'prestador_nome', 'prestador_telefone', 'prestador_placa', 'eta_minutos', 'avaliacao', 'sga_codigo_atendimento',
    ];
    protected $casts = ['eta_minutos' => 'integer', 'avaliacao' => 'integer'];

    public static function novoProtocolo(): string
    {
        do {
            $p = 'AS-' . random_int(10000, 99999);
        } while (static::where('protocolo', $p)->exists());

        return $p;
    }
}
