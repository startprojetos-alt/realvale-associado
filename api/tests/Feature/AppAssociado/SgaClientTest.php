<?php

namespace Tests\Feature\AppAssociado;

use App\Services\Sga\SgaClient;
use App\Services\Sga\SgaException;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SgaClientTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['sga.base_url' => 'https://sga.test/v2', 'sga.token' => 'tok-assoc', 'sga.usuario' => 'u', 'sga.senha' => 's']);
    }

    public function test_autentica_com_token_da_associacao_e_usa_token_do_usuario()
    {
        Http::fake([
            'sga.test/v2/usuario/autenticar' => Http::response(['mensagem' => 'OK', 'token_usuario' => 'tok-user']),
            'sga.test/v2/associado/buscar/*' => Http::response(['codigo_associado' => '1', 'nome' => 'X', 'veiculos' => []]),
        ]);

        $d = (new SgaClient())->buscarAssociadoPorCpf('12345678909');

        $this->assertSame('X', $d['nome']);
        Http::assertSent(function ($r) {
            return str_ends_with($r->url(), '/usuario/autenticar') && $r->hasHeader('Authorization', 'Bearer tok-assoc') && $r['usuario'] === 'u';
        });
        Http::assertSent(function ($r) {
            return str_contains($r->url(), '/associado/buscar/12345678909/cpf') && $r->hasHeader('Authorization', 'Bearer tok-user');
        });
    }

    public function test_login_recusado_vira_excecao()
    {
        Http::fake(['sga.test/v2/usuario/autenticar' => Http::response(['error' => ['mensagem' => 'Usuário ou senha inválidos', 'codigo_erro' => 401]], 401)]);
        $this->expectException(SgaException::class);
        (new SgaClient())->buscarAssociadoPorCpf('12345678909');
    }

    public function test_reautentica_quando_token_do_usuario_expira()
    {
        Http::fakeSequence('sga.test/v2/usuario/autenticar')
            ->push(['token_usuario' => 'velho'])->push(['token_usuario' => 'novo']);
        Http::fakeSequence('sga.test/v2/buscar/boleto/*')
            ->push(['error' => 'x'], 401)->push(['nosso_numero' => '9', 'cpf_associado' => '1']);

        $b = (new SgaClient())->buscarBoleto('9');
        $this->assertSame('9', $b['nosso_numero']);
    }
}
