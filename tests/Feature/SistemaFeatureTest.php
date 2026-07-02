<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Departamento;
use App\Models\Colaborador;
use App\Models\AutorizacaoSaida;

class SistemaFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Seed básico para testes
        $this->depto = Departamento::create(['codigo' => 'TI', 'descricao' => 'Tecnologia', 'ativo' => true]);
        
        $this->admin = User::factory()->create([
            'role' => 'admin',
            're' => '12345',
            'departamento_id' => $this->depto->id
        ]);
        
        $this->portaria = User::factory()->create([
            'role' => 'portaria',
            're' => '33333'
        ]);

        $this->colaborador = Colaborador::create([
            're' => '99999',
            'nome' => 'João Teste',
            'departamento_id' => $this->depto->id,
            'email' => 'joao@teste.com'
        ]);
    }

    public function test_login_screen_can_be_rendered()
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen()
    {
        $response = $this->post('/login', [
            'email' => $this->admin->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect('/');
    }

    public function test_inicial_dashboard_renders_for_authenticated_users()
    {
        $response = $this->actingAs($this->admin)->get('/inicial');
        $response->assertStatus(200);
        $response->assertSee('Fluxo de Saídas');
    }

    public function test_can_create_nova_saida()
    {
        $this->withoutExceptionHandling();
        $response = $this->actingAs($this->admin)->post('/saidas', [
            're' => $this->colaborador->re,
            'nome' => $this->colaborador->nome,
            'departamento_id' => $this->depto->id,
            're_autorizador' => $this->admin->re,
            'tipo_saida' => 1,
            'saida_retorno' => 1,
            'obs' => 'Teste de saída'
        ]);

        $response->assertRedirect('/');
        $this->assertDatabaseHas('autorizacao_saidas', [
            're' => '99999',
            'obs' => 'Teste de saída'
        ]);
    }

    public function test_portaria_pode_liberar_saida()
    {
        $saida = AutorizacaoSaida::create([
            're' => $this->colaborador->re,
            'nome' => $this->colaborador->nome,
            'departamento_id' => $this->depto->id,
            're_autorizador' => $this->admin->re,
            'tipo_saida' => 1,
            'saida_retorno' => 1,
            'status' => 0 // Aguardando Liberação
        ]);

        $response = $this->actingAs($this->portaria)->post("/saidas/{$saida->id_controle_saida}/status", [
            'acao' => 'liberar_saida'
        ]);

        $response->assertRedirect('/');
        $this->assertDatabaseHas('autorizacao_saidas', [
            'id_controle_saida' => $saida->id_controle_saida,
            'status' => 0 // Continua 0 (Em Saída) porque tem retorno
        ]);
        
        $saidaAtualizada = AutorizacaoSaida::find($saida->id_controle_saida);
        $this->assertNotNull($saidaAtualizada->hora_saida);
    }

    public function test_relatorio_pode_ser_acessado()
    {
        $response = $this->actingAs($this->admin)->post('/relatorio', [
            'data_inicio' => now()->format('Y-m-d'),
            'data_fim' => now()->format('Y-m-d')
        ]);

        $response->assertStatus(200);
        $response->assertViewHas('saidas');
    }
    
    public function test_relatorio_pode_ser_exportado_excel()
    {
        $response = $this->actingAs($this->admin)->get('/relatorio/exportar/excel?data_inicio=' . now()->format('Y-m-d') . '&data_fim=' . now()->format('Y-m-d'));
        
        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }
    
    public function test_relatorio_pode_ser_exportado_pdf()
    {
        $response = $this->actingAs($this->admin)->get('/relatorio/exportar/pdf?data_inicio=' . now()->format('Y-m-d') . '&data_fim=' . now()->format('Y-m-d'));
        
        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_ultima_atualizacao_endpoint()
    {
        $response = $this->actingAs($this->portaria)->get('/inicial/ultima-atualizacao');
        $response->assertStatus(200);
        $response->assertJsonStructure(['ultima_atualizacao']);
    }
}
