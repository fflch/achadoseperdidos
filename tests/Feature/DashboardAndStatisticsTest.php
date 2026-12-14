<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\ItemStatus;
use App\Models\Item;
use App\Models\User;
use App\Services\DashboardService;
use App\Services\StatisticsService;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class DashboardAndStatisticsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('role_has_permissions');
        Schema::dropIfExists('model_has_roles');
        Schema::dropIfExists('model_has_permissions');
        Schema::dropIfExists('roles');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('items');
        Schema::dropIfExists('users');

        (require database_path('migrations/2026_12_11_171500_create_permission_tables.php'))->up();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
        Permission::findOrCreate('admin', 'senhaunica');
        Permission::findOrCreate('manager', 'senhaunica');
        Permission::findOrCreate('user', 'senhaunica');

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->integer('codpes')->nullable();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->boolean('local')->default(false);
            $table->rememberToken();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();
            $table->string('status')->default('disponivel');
            $table->date('found_at')->nullable();
            $table->string('delivered_to')->nullable();
            $table->text('receiver_doc')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->uuid('user_uuid')->nullable();
            $table->foreignId('criado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('atualizado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function createAuthorizedUser(): User
    {
        config()->set('senhaunica.admins', ['123456']);

        return User::factory()->create([
            'codpes' => '123456',
        ]);
    }

    public function test_dashboard_service_pads_six_months_and_calculates_operational_counts(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 3, 31, 14, 0, 0));

        Item::create([
            'name' => 'Carteira',
            'description' => 'Couro marrom',
            'status' => ItemStatus::Available,
            'found_at' => '2026-03-31',
        ]);

        Item::create([
            'name' => 'Guarda-chuva',
            'description' => 'Preto',
            'status' => ItemStatus::Delivered,
            'found_at' => '2026-02-15',
            'delivered_to' => 'Maria Silva',
            'receiver_doc' => '12345678900',
            'delivered_at' => '2026-03-31 10:00:00',
        ]);

        Item::create([
            'name' => 'Chaveiro Antigo',
            'description' => 'Com 2 chaves',
            'status' => ItemStatus::Available,
            'found_at' => '2026-01-10',
        ]);

        $service = new DashboardService;
        $dados = $service->obterDadosDashboard();

        $this->assertSame(3, $dados['total_items']);
        $this->assertSame(2, $dados['items_disponiveis']);
        $this->assertSame(1, $dados['items_entregues']);
        $this->assertSame(1, $dados['encontrados_hoje']);
        $this->assertSame(1, $dados['entregues_hoje']);
        $this->assertSame(1, $dados['itens_antigos']);

        $mensal = $dados['estatisticas_mensais'];
        $this->assertCount(6, $mensal);
        $this->assertSame(
            ['Out/25', 'Nov/25', 'Dez/25', 'Jan/26', 'Fev/26', 'Mar/26'],
            $mensal->pluck('label')->all()
        );
        $this->assertSame([0, 0, 0, 1, 1, 1], $mensal->pluck('count')->all());
        $this->assertSame([0, 0, 0, 0, 1, 0], $mensal->pluck('delivered')->all());
    }

    public function test_statistics_service_computes_accurate_kpis_and_portuguese_periods(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 13, 12, 0, 0));

        Item::create([
            'name' => 'Celular Tecno Spark',
            'description' => 'Encontrado na sala 10',
            'status' => ItemStatus::Available,
            'found_at' => '2026-12-13',
        ]);

        $service = new StatisticsService;
        $kpis = $service->obterKpis();

        $this->assertSame(1, $kpis['total_encontrados']);
        $this->assertSame(0, $kpis['total_entregues']);
        $this->assertSame(1, $kpis['pendentes']);
        $this->assertSame(0.0, $kpis['eficiencia']);
        $this->assertSame(1.0, $kpis['media_mensal']);

        $tendencia = $service->obterTendenciaMensal();
        $this->assertCount(12, $tendencia);
        $this->assertSame('Dez/26', $tendencia->last()['label']);
        $this->assertSame(1, $tendencia->last()['count']);

        $relatorios = $service->obterRelatoriosPeriodo();
        $this->assertCount(6, $relatorios);
        $this->assertSame('Jul/2026', $relatorios[0]['periodo']);
        $this->assertSame('Dez/2026', $relatorios[5]['periodo']);
        $this->assertSame(1, $relatorios[5]['encontrados']);
        $this->assertSame(0, $relatorios[5]['entregues']);
        $this->assertSame(1, $relatorios[5]['pendentes']);
    }

    public function test_statistics_service_handles_empty_database_and_multiple_months(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 13, 12, 0, 0));

        $service = new StatisticsService;
        $kpis = $service->obterKpis();

        $this->assertSame(0, $kpis['total_encontrados']);
        $this->assertSame(0.0, $kpis['eficiencia']);
        $this->assertSame(0.0, $kpis['media_mensal']);

        // Add 6 items across 3 months (Oct, Nov, Dec) -> monthly avg should be 2.0
        foreach (['2026-10-05', '2026-10-20', '2026-11-11', '2026-11-12', '2026-12-01', '2026-12-02'] as $i => $date) {
            Item::create([
                'name' => "Item {$i}",
                'description' => 'Descrição',
                'status' => $i < 3 ? ItemStatus::Delivered : ItemStatus::Available,
                'found_at' => $date,
                'delivered_to' => $i < 3 ? 'Pessoa' : null,
                'receiver_doc' => $i < 3 ? '00011122233' : null,
                'delivered_at' => $i < 3 ? now() : null,
            ]);
        }

        $kpis = $service->obterKpis();
        $this->assertSame(6, $kpis['total_encontrados']);
        $this->assertSame(3, $kpis['total_entregues']);
        $this->assertSame(3, $kpis['pendentes']);
        $this->assertSame(50.0, $kpis['eficiencia']);
        $this->assertSame(2.0, $kpis['media_mensal']);
    }

    public function test_dashboard_and_statistics_routes_render_cleanly_for_authorized_user(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 13, 12, 0, 0));
        $user = $this->createAuthorizedUser();

        Item::create([
            'name' => 'Notebook Dell',
            'description' => 'Prata 14 polegadas',
            'status' => ItemStatus::Available,
            'found_at' => '2026-12-13',
        ]);

        $dashboardResponse = $this->actingAs($user)->get(route('dashboard'));
        $dashboardResponse->assertOk();
        $dashboardResponse->assertSee('Busca & Acesso Rápido', false);
        $dashboardResponse->assertSee('Taxa de Devolução');
        $dashboardResponse->assertSee('Notebook Dell');
        $dashboardResponse->assertDontSee('Itens em Risco');
        $dashboardResponse->assertDontSee('<div class="jira-card-header">Controller</div>', false);

        $statsResponse = $this->actingAs($user)->get(route('statistics'));
        $statsResponse->assertOk();
        $statsResponse->assertSee('Tendência Mensal (Últimos 12 Meses)');
        $statsResponse->assertSee('Dez/2026');
        $statsResponse->assertSee('fas fa-search');
        $statsResponse->assertDontSee('bi-search');
        $statsResponse->assertDontSee('bg-opacity-10');
        $statsResponse->assertDontSee('fw-bold');
    }

    public function test_dashboard_and_statistics_render_empty_state_without_errors(): void
    {
        $user = $this->createAuthorizedUser();

        $dashboardResponse = $this->actingAs($user)->get(route('dashboard'));
        $dashboardResponse->assertOk();
        $dashboardResponse->assertSee('Nenhum item cadastrado ainda.');
        $dashboardResponse->assertSee('Nenhuma movimentação registrada até o momento.');

        $statsResponse = $this->actingAs($user)->get(route('statistics'));
        $statsResponse->assertOk();
        $statsResponse->assertSee('Sem registros');
    }
}
