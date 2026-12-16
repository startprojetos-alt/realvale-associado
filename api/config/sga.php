<?php

/*
| Integração com o SGA Hinova (API v2).
| Documentação: https://api.hinova.com.br/api/sga/v2/doc/
|
| As credenciais ficam SOMENTE no .env do servidor. Nunca no app.
*/
return [
    'base_url' => env('SGA_BASE_URL', 'https://api.hinova.com.br/api/sga/v2'),

    // Token da associação (gerado no SGA). Usado para autenticar o usuário de integração.
    'token' => env('SGA_TOKEN'),

    // Usuário do SGA usado pela integração (de preferência só com permissão de consulta).
    'usuario' => env('SGA_USUARIO'),
    'senha' => env('SGA_SENHA'),

    // true = usa dados fictícios (App\Services\Sga\SgaFake) em vez de chamar a Hinova.
    'fake' => env('SGA_FAKE', false),

    'timeout' => env('SGA_TIMEOUT', 20),

    // Códigos usados ao registrar atendimentos (chamados/assistência) no SGA.
    // Consulte os códigos em listar/tipo-atendimento, listar/departamento e listar/status-atendimento.
    'atendimento' => [
        'status_aberto' => env('SGA_ATENDIMENTO_STATUS_ABERTO'),
        'tipo_reclamacao' => env('SGA_ATENDIMENTO_TIPO_RECLAMACAO'),
        'tipo_assistencia' => env('SGA_ATENDIMENTO_TIPO_ASSISTENCIA'),
        'departamento_padrao' => env('SGA_ATENDIMENTO_DEPARTAMENTO'),
    ],
];
