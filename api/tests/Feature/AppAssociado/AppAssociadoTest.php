<?php

namespace Tests\Feature\AppAssociado;

use App\Models\AppAssociado\AppAssociado;
use App\Models\AppAssociado\AppEvento;
use App\Services\Sga\SgaFake;
use App\Services\Sga\SgaGateway;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AppAssociadoTest extends TestCase
{
    use RefreshDatabase;

    private const DOC = '12345678909';

    /** @var SgaFake */
    private $sga;

    protected function setUp(): void
    {
        parent::setUp();
        $this->sga = new SgaFake();
        $this->app->instance(SgaGateway::class, $this->sga);
        Storage::fake();
    }

    private function loginCompleto(): string
    {
        $t = $this->postJson('/api/app/login', ['documento' => self::DOC, 'senha' => 'RV' . self::DOC])->json('token');
        $this->withToken($t)->postJson('/api/app/senha', ['nova_senha' => 'nova123'])->assertOk();

        return $t;
    }

    public function test_primeiro_acesso_exige_senha_inicial_rv_mais_documento()
    {
        $this->postJson('/api/app/login', ['documento' => '123.456.789-09', 'senha' => 'qualquer'])->assertStatus(401);
        $this->assertDatabaseCount('app_associados', 0);

        $r = $this->postJson('/api/app/login', ['documento' => '123.456.789-09', 'senha' => 'rv12345678909'])->assertOk();
        $this->assertTrue($r->json('trocar_senha'));
        $this->assertDatabaseHas('app_associados', ['documento' => self::DOC, 'must_change_password' => true]);
    }

    public function test_documento_que_nao_existe_no_sga_nao_entra()
    {
        $this->postJson('/api/app/login', ['documento' => '11122200000', 'senha' => 'RV11122200000'])->assertStatus(401);
        $this->assertDatabaseCount('app_associados', 0);
    }

    public function test_associado_inativo_nao_entra()
    {
        $this->postJson('/api/app/login', ['documento' => '11122299999', 'senha' => 'RV11122299999'])->assertStatus(403);
    }

    public function test_sem_trocar_senha_so_libera_a_troca()
    {
        $t = $this->postJson('/api/app/login', ['documento' => self::DOC, 'senha' => 'RV' . self::DOC])->json('token');
        $this->withToken($t)->getJson('/api/app/me')->assertStatus(403)->assertJson(['codigo' => 'TROCAR_SENHA']);

        $this->withToken($t)->postJson('/api/app/senha', ['nova_senha' => 'RV' . self::DOC])->assertStatus(422);
        $this->withToken($t)->postJson('/api/app/senha', ['nova_senha' => 'abc'])->assertStatus(422);
        $this->withToken($t)->postJson('/api/app/senha', ['nova_senha' => 'nova123'])->assertOk();
        $this->withToken($t)->getJson('/api/app/me')->assertOk()->assertJsonPath('documento', self::DOC);
    }

    public function test_depois_da_troca_senha_inicial_deixa_de_valer()
    {
        $this->loginCompleto();
        $this->postJson('/api/app/login', ['documento' => self::DOC, 'senha' => 'RV' . self::DOC])->assertStatus(401);
        $r = $this->postJson('/api/app/login', ['documento' => self::DOC, 'senha' => 'nova123'])->assertOk();
        $this->assertFalse($r->json('trocar_senha'));
    }

    public function test_token_invalido_recebe_401()
    {
        $this->withToken('invalido')->getJson('/api/app/me')->assertStatus(401);
    }

    public function test_perfil_veiculo_e_coberturas()
    {
        $t = $this->loginCompleto();
        $this->withToken($t)->getJson('/api/app/me')->assertOk()->assertJsonCount(2, 'veiculos');
        $this->withToken($t)->getJson('/api/app/veiculos/rvl2b45')->assertOk()
            ->assertJsonPath('placa', 'RVL2B45')->assertJsonFragment(['VIDROS'])
            ->assertJsonMissing(['CARRO RESERVA'])->assertJsonPath('situacao_financeira', 'ADIMPLENTE');
        $this->withToken($t)->getJson('/api/app/veiculos/AAA9999')->assertStatus(404);
    }

    public function test_boletos_lista_e_detalhe()
    {
        $t = $this->loginCompleto();
        $r = $this->withToken($t)->getJson('/api/app/boletos')->assertOk();
        $this->assertCount(4, $r->json('boletos'));
        $this->assertSame('aberto', $r->json('boletos.0.status'));
        $this->assertNotEmpty($r->json('boletos.0.linha_digitavel'));
        $this->assertNotEmpty($r->json('boletos.0.pix_copia_cola'));
        $this->assertNull($r->json('boletos.1.linha_digitavel'));

        $this->withToken($t)->getJson('/api/app/boletos/900101')->assertOk()->assertJsonPath('status', 'aberto')
            ->assertJsonPath('pdf_url', 'https://example.com/boleto-teste/900101.pdf');
        $this->withToken($t)->getJson('/api/app/boletos/900106')->assertStatus(404);
        $this->withToken($t)->getJson('/api/app/boletos/000000')->assertStatus(404);
    }

    public function test_comunicar_evento_e_acompanhar_conserto()
    {
        $t = $this->loginCompleto();
        $fotos = [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg'), UploadedFile::fake()->image('c.jpg')];

        $this->withToken($t)->post('/api/app/eventos', ['placa' => 'RVL2B45', 'tipo' => 'Colisão', 'fotos' => [$fotos[0]]], ['Accept' => 'application/json'])
            ->assertStatus(422);

        $r = $this->withToken($t)->post('/api/app/eventos', [
            'placa' => 'RVL2B45', 'tipo' => 'Colisão', 'descricao' => 'Batida traseira',
            'fotos' => $fotos, 'rotulos' => ['Frente', 'Traseira', 'Dano'],
        ], ['Accept' => 'application/json'])->assertStatus(201);
        $protocolo = $r->json('protocolo');
        $this->assertSame(0, $r->json('etapa'));
        $this->assertCount(3, $r->json('arquivos'));

        $this->withToken($t)->postJson("/api/app/eventos/$protocolo/mensagens", ['texto' => 'Tem previsão?'])->assertStatus(201);
        $this->withToken($t)->postJson("/api/app/eventos/$protocolo/retirada")->assertStatus(422);

        AppEvento::where('protocolo', $protocolo)->first()->irParaEtapa(AppEvento::ETAPA_PRONTO);
        $this->withToken($t)->postJson("/api/app/eventos/$protocolo/retirada")->assertOk()->assertJsonPath('etapa', AppEvento::ETAPA_ENTREGUE);
        $this->withToken($t)->postJson("/api/app/eventos/$protocolo/avaliacao", ['nota' => 5])->assertOk()->assertJsonPath('avaliacao', 5);

        $lista = $this->withToken($t)->getJson('/api/app/eventos')->assertOk();
        $this->assertCount(1, $lista->json('eventos'));
        $this->assertSame('2025-0932', $lista->json('eventos_sga.0.protocolo'));
    }

    public function test_evento_de_outro_veiculo_e_recusado()
    {
        $t = $this->loginCompleto();
        $fotos = [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg'), UploadedFile::fake()->image('c.jpg')];
        $this->withToken($t)->post('/api/app/eventos', ['placa' => 'ZZZ1Z11', 'tipo' => 'Colisão', 'fotos' => $fotos], ['Accept' => 'application/json'])
            ->assertStatus(404);
    }

    public function test_associado_nao_ve_evento_de_outro()
    {
        $t = $this->loginCompleto();
        $outro = AppAssociado::create(['documento' => '98765432100', 'must_change_password' => false]);
        $outro->eventos()->create(['protocolo' => '2026-9999', 'placa' => 'XXX1X11', 'tipo' => 'Colisão']);
        $this->withToken($t)->getJson('/api/app/eventos/2026-9999')->assertStatus(404);
    }

    public function test_assistencia_24h_registra_no_sga_e_cancela()
    {
        $t = $this->loginCompleto();
        $r = $this->withToken($t)->postJson('/api/app/assistencias', [
            'placa' => 'RVL-2B45', 'servico' => 'Troca de pneu', 'endereco' => 'Av. Dom Pedro I, 3450',
        ])->assertStatus(201)->assertJsonPath('status', 'recebido');
        $this->assertCount(1, $this->sga->atendimentosCadastrados);

        $p = $r->json('protocolo');
        $this->withToken($t)->postJson("/api/app/assistencias/$p/avaliacao", ['nota' => 4])->assertStatus(422);
        $this->withToken($t)->postJson("/api/app/assistencias/$p/cancelar")->assertOk()->assertJsonPath('status', 'cancelado');
    }

    public function test_chamados_e_indicacao()
    {
        $t = $this->loginCompleto();
        $this->withToken($t)->postJson('/api/app/chamados', [
            'categoria' => 'Reclamação', 'assunto' => 'Atendimento demorado', 'mensagem' => 'Esperei muito.',
        ])->assertStatus(201);
        $lista = $this->withToken($t)->getJson('/api/app/chamados')->assertOk();
        $this->assertCount(2, $lista->json('chamados'));

        $this->withToken($t)->postJson('/api/app/indicacoes', ['nome' => 'Carlos', 'telefone' => '(12) 99999-0000'])->assertStatus(201);
        $this->assertSame('12', $this->sga->indicacoesCadastradas[0]['ddd_telefone']);
    }
}
