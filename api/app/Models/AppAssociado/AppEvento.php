<?php

namespace App\Models\AppAssociado;

use Illuminate\Database\Eloquent\Model;

class AppEvento extends Model
{
    protected $table = 'app_eventos';

    public const ETAPAS = [
        ['Evento comunicado', 'Recebemos sua comunicação'],
        ['Em análise', 'Conferência de documentos e fotos'],
        ['Vistoria', 'Avaliação dos danos'],
        ['Orçamento aprovado', 'Reparo autorizado pela Realvale'],
        ['Aguardando peças', 'Peças solicitadas aos fornecedores'],
        ['Em reparo', 'Funilaria, mecânica e pintura'],
        ['Pronto para retirada', 'Veículo liberado na oficina'],
        ['Entregue', 'Retirado pelo associado'],
    ];
    public const ETAPA_PRONTO = 6;
    public const ETAPA_ENTREGUE = 7;

    public const TIPOS = ['Colisão', 'Roubo / furto', 'Vidros', 'Alagamento / natureza', 'Incêndio', 'Dano a terceiro'];

    protected $fillable = [
        'protocolo', 'placa', 'tipo', 'descricao', 'data_ocorrencia', 'local', 'latitude', 'longitude',
        'terceiro', 'etapa', 'oficina_nome', 'oficina_endereco', 'oficina_telefone', 'previsao_entrega',
        'participacao', 'sga_codigo_evento', 'avaliacao',
    ];
    protected $casts = [
        'terceiro' => 'array', 'data_ocorrencia' => 'datetime', 'previsao_entrega' => 'date',
        'participacao' => 'float', 'etapa' => 'integer', 'avaliacao' => 'integer',
    ];

    public static function novoProtocolo(): string
    {
        $ano = now()->format('Y');
        $seq = static::where('protocolo', 'like', "$ano-%")->count() + 1;

        return sprintf('%s-%04d', $ano, $seq);
    }

    /** Avança para a etapa informada e registra no histórico. */
    public function irParaEtapa(int $etapa, ?string $descricao = null): void
    {
        $this->etapa = $etapa;
        $this->save();
        $this->historicos()->create(['etapa' => $etapa, 'descricao' => $descricao ?? self::ETAPAS[$etapa][0]]);
    }

    public function associado()
    {
        return $this->belongsTo(AppAssociado::class, 'associado_id');
    }

    public function historicos()
    {
        return $this->hasMany(AppEventoHistorico::class, 'evento_id');
    }

    public function mensagens()
    {
        return $this->hasMany(AppEventoMensagem::class, 'evento_id');
    }

    public function arquivos()
    {
        return $this->hasMany(AppEventoArquivo::class, 'evento_id');
    }
}
