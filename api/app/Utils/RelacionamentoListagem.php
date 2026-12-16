<?php

return [
  //exemplo de constante para o join --
  "join_autorizacoes_usuario" =>
  [
    "usuarios", "autorizacoes.usuario_id", "usuarios.id"
  ],

  "join_autorizacoes_permissoes" =>
  [
    "permissoes", "autorizacoes.id", "permissoes.autorizacao_id"
  ],

  "join_permissoes_modulo" =>
  [
    "modulos", "permissoes.modulo_id", "modulos.id"
  ],

  "join_boleto_layouts_modelo" =>
  [
    "boleto_modelos", "boleto_layouts.modelo_id", "boleto_modelos.id"
  ],

  "join_grupos_acessos_permissoes" =>
  [
    "permissoes", "grupos_acessos.id", "permissoes.grupo_acessos_id"
  ],

  "join_grupos_acessos_condominios" => [
    ["s_grupo_acessos_recursos","grupos_acessos.id","s_grupo_acessos_recursos.grupo_acessos_id"],
    ["condominios",function($join) {
      $join->on("s_grupo_acessos_recursos.recurso_id","=","condominios.id");
      $join->where("s_grupo_acessos_recursos.recurso_type","App\\Condominio");
    }]
  ],

  "join_unidades_proprietario_atual" => [
    ["vinculos",function($join) {
      $join->on("vinculos.unidade_id", "=" ,"unidades.id");
      $join->where("vinculos.tipo",'proprietario');

      $join->where(function($query) {
        $query->orWhere("vinculos.fim",null);
        $query->orWhere("vinculos.fim",'>',time());
        $query->limit(1);
      });
    }],
  ],

  "join_acordos_parcelas" => [
    ["s_l_acordo_boleto",function($join) {
      $join->on("s_l_acordo_boleto.acordo_id", "=" ,"acordos.id");
      $join->where("s_l_acordo_boleto.tipo",'parcela');
    }],
    ["boletos", "s_l_acordo_boleto.boleto_id", "boletos.id"]
  ],

  "join_acordos_unidade" =>[
    "unidades", "acordos.unidade_id", "unidades.id"
  ],

  "join_acordos_boletos" =>
  [
    ["s_l_acordo_boleto",function($join) {
      $join->on("s_l_acordo_boleto.acordo_id", "=" ,"acordos.id");
      $join->where("s_l_acordo_boleto.tipo",'parcela');
    }],
    ["boletos", "s_l_acordo_boleto.boleto_id", "boletos.id"]
  ],

  // "join_historicos_contas" => [
  //   ["contas",function($join) {
  //     $join->on("historicos.conta_debito_id", "=" ,"contas.id")->orOn("historicos.conta_credito_id", "=" ,"contas.id");
  //   }],
  // ],

  // "join_historicos_contaDebito" => [
  //   "contas" , "contas.id","historicos.conta_debito_id"
  // ],

  // "join_historicos_contaCredito" => [
  //   "contas" , "contas.id","historicos.conta_credito_id"
  // ],

  "join_lancamentos_debito" => [
    "contas" , "contas.id","lancamentos.debito_id"
  ],

  "join_lancamentos_credito" => [
    "contas" , "contas.id","lancamentos.credito_id"
  ],

  "join_lancamentos_conta" => [
    ["contas",function($join) {
      $join->on("lancamentos.debito_id", "=" ,"contas.id");
      $join->orOn("lancamentos.credito_id", "=" ,"contas.id");
    }],
  ],

  "join_proprietario_atual_pessoa" => [
    "pessoas","pessoas.id","vinculos.pessoa_id"
  ],

  "join_mapa_interacoes_interacoes" =>[
    ["s_ligacao_mapa_interacoes","mapa_interacoes.id","s_ligacao_mapa_interacoes.mapa_interacoes_id"],
    ["s_usuario_interacoes","s_ligacao_mapa_interacoes.usuario_interacao_id","s_usuario_interacoes.id"],
  ],

  "join_mapa_interacoes_permissoes" =>[
    "permissoes","mapa_interacoes.id","permissoes.mapa_interacao_id"
  ],

  "join_controle_acesso_periodos" => [
    "periodos", "controle_acesso.id", "periodos.controle_acesso_id"
  ],

  "join_plano_conta_condominio" =>[
    "condominios", "plano_conta.id", "condominios.plano_conta_id"
  ],

  "join_regras_tabelas" =>[
    "tabelas_consumo", "regras.id", "tabelas_consumo.regra_id"
  ],

  "join_taxa_extras_unidade" =>[
    "unidades", "taxa_extras.unidade_id", "unidades.id"
  ],

  "join_grupos_unidades_unidades" =>[
    ["s_ligacao_unidades_grupo_unidades", "grupos_unidades.id", "s_ligacao_unidades_grupo_unidades.grupo_unidades_id"],
    ["unidades", "unidades.id", "s_ligacao_unidades_grupo_unidades.unidade_id"],
  ],

  "join_p_rateios_grupo_unidades" => [
    "grupos_unidades", "p_rateios.grupo_unidades_id", "grupos_unidades.id"
  ],

  "join_leituras_leitura_itens" => [
    "leitura_itens", "leituras.id", "leitura_itens.leitura_id"
  ],

  "join_notas_parcelas" => [
    "parcelas", "notas.id", "parcelas.nota_id"
  ],

  "join_notas_despesas" => [
    "despesa_itens", "notas.id", "despesa_itens.nota_id"
  ],

  "join_notas_despesa_itens" => [
    "despesa_itens", "notas.id", "despesa_itens.nota_id"
  ],

  "join_unidades_bloco" =>
  [
    "blocos", "unidades.bloco_id", "blocos.id"
  ],

  "join_unidade_bloco" =>
  [
    "blocos", "unidades.bloco_id", "blocos.id"
  ],

  "join_ambientes_bloco" =>
  [
    "blocos", "ambientes.bloco_id", "blocos.id"
  ],

  "join_ambientes_receita" =>
  [
    "contas", "ambientes.receita_id", "contas.id"
  ],

  "join_relogios_emissor" =>
  [
    "emissores", "relogios.emissor_id", "emissores.id"
  ],

  "join_taxa_extras_emissor" =>
  [
    "taxa_extras", "emissores.id", "taxa_extras.emissor_id"
  ],

  "join_unidades_condominio" =>
  [
    "condominios", "unidades.condominio_id", "condominios.id"
  ],

  'join_emissores_banco' =>
  [
    "bancos", "emissores.banco_id","bancos.id"
  ],

  'join_plano_conta_administradora' =>
  [
    "administradoras", "plano_conta.administradora_id","administradoras.id"
  ],

  'join_fornecedores_administradora' =>
  [
    "administradoras", "fornecedores.administradora_id","administradoras.id"
  ],

  "join_ocorrencias_condominio" =>
  [
    "condominios", "ocorrencias.condominio_id", "condominios.id"
  ],

  "join_regras_administradora" =>
  [
    "administradoras", "regras.administradora_id", "administradoras.id"
  ],

  "join_garagens_unidade" =>
  [
    "unidades", "garagens.unidade_id", "unidades.id"
  ],

  "join_p_rateios_grupo" =>
  [
    "grupos_unidades", "p_rateios.grupo_unidades_id", "grupos_unidades.id"
  ],

  "join_ambientes_conta" =>
  [
    "contas", "ambientes.receita_id", "contas.id"
  ],

  "join_relogios_bloco" =>
  [
    "blocos", "relogios.bloco_id", "blocos.id"
  ],

  "join_notas_fornecedor" =>
  [
    "fornecedores", "notas.fornecedor_id", "fornecedores.id"
  ],

  "join_boletos_unidade" =>
  [
    "unidades", "boletos.unidade_id", "unidades.id"
  ],

  "join_condominios_administradora" =>
  [
    "administradoras", "condominios.administradora_id", "administradoras.id"
  ],

  "join_condominios_unidades" =>
  [
    "unidades", "condominios.id", "unidades.condominio_id"
  ],

  "join_contadores_pessoa" =>
  [
    "pessoas", "contadores.pessoa_id", "pessoas.id"
  ],

  "join_vinculos_pessoa" =>
  [
    "pessoas", "vinculos.pessoa_id", "pessoas.id"
  ],

  "join_bloqueio_reservas_ambiente" =>
  [
    "ambientes", "bloqueio_reservas.ambiente_id", "ambientes.id"
  ],

  "join_conta_bancarias_banco" =>
  [
    "bancos", "conta_bancarias.banco_id", "bancos.id"
  ],

  'join_produto_servicos_administradora' =>
  [
    "administradoras", "produto_servicos.administradora_id","administradoras.id"
  ],

  'join_documentos_documentoGrupo' =>
  [
    "documento_grupos", "documentos.documento_grupo_id","documento_grupos.id"
  ],

  'join_cheque_layouts_banco' =>
  [
    "bancos", "cheque_layouts.banco_id","bancos.id"
  ],

  'join_vinculos_unidade' =>
  [
    "unidades", "vinculos.unidade_id","unidades.id"
  ],

  'join_reservas_periodo' =>
  [
    "periodos", "reservas.periodo_id","periodos.id"
  ],

  'join_reservas_unidade' =>
  [
    "unidades", "reservas.unidade_id","unidades.id"
  ],
];
