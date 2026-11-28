<?php

use App\Domain\Agenda\Enums\ModoAgenda;
use App\Domain\Agenda\Services\ControleAgendaService;
use App\Models\Congregacao;
use App\Models\ControleAgenda;
use App\Models\HistoricoControleAgenda;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Fora da janela de antecipação (nov/dez), salvo nos testes que mudam isso.
    Carbon::setTestNow('2026-03-15 10:00:00');
    $this->service = new ControleAgendaService();
});

afterEach(fn () => Carbon::setTestNow());

/** Helpers: ajuste aos states reais das suas factories. */
function adminGeral(): User
{
    /** @var User */
    return User::factory()->admin()->create();
}

function liderDe(Congregacao $congregacao): User
{
    /** @var User */
    return User::factory()->lider($congregacao)->create();
}

/** @param array<string, mixed> $attrs */
function novaCongregacao(array $attrs = []): Congregacao
{
    /** @var Congregacao */
    return Congregacao::factory()->create($attrs);
}

// ---------- modoDoAno ----------

it('retorna Bloqueada quando o ano não tem controle cadastrado', function () {
    expect($this->service->modoDoAno(2030))->toBe(ModoAgenda::Bloqueada);
});

it('retorna o modo gravado para o ano', function () {
    ControleAgenda::query()->create(['ano' => 2027, 'modo' => ModoAgenda::Liberada]);

    expect($this->service->modoDoAno(2027))->toBe(ModoAgenda::Liberada);
});

// ---------- podeGerenciar ----------

it('admin geral sempre pode gerenciar', function () {
    $cong = novaCongregacao();

    expect($this->service->podeGerenciar(adminGeral(), 2027, $cong->id))->toBeTrue();
});

it('nega quando o usuário não é admin nem líder', function () {
    $usuario = Mockery::mock(User::class)->makePartial();
    $usuario->shouldReceive('isAdminGeral')->andReturn(false);
    $usuario->shouldReceive('isLiderCongregacao')->andReturn(false);

    expect($this->service->podeGerenciar($usuario, 2027, 1))->toBeFalse();
});

it('nega quando o líder não pertence à congregação informada', function () {
    $minha = novaCongregacao();
    $outra = novaCongregacao();
    ControleAgenda::query()->create(['ano' => 2027, 'modo' => ModoAgenda::Liberada]);

    expect($this->service->podeGerenciar(liderDe($minha), 2027, $outra->id))->toBeFalse();
});

it('nega ao líder quando o ano está Bloqueada', function () {
    $cong = novaCongregacao();

    expect($this->service->podeGerenciar(liderDe($cong), 2027, $cong->id))->toBeFalse();
});

it('libera ao líder quando o ano está Liberada', function () {
    $cong = novaCongregacao();
    ControleAgenda::query()->create(['ano' => 2027, 'modo' => ModoAgenda::Liberada]);

    expect($this->service->podeGerenciar(liderDe($cong), 2027, $cong->id))->toBeTrue();
});

it('em SomenteSede libera apenas a congregação sede', function () {
    ControleAgenda::query()->create(['ano' => 2027, 'modo' => ModoAgenda::SomenteSede]);

    $sede = novaCongregacao(['is_sede' => true]);
    $comum = novaCongregacao(['is_sede' => false]);

    expect($this->service->podeGerenciar(liderDe($sede), 2027, $sede->id))->toBeTrue()
        ->and($this->service->podeGerenciar(liderDe($comum), 2027, $comum->id))->toBeFalse();
});

// ---------- isPeriodoAntecipacao ----------

it('detecta antecipação apenas para o ano seguinte em nov/dez', function () {
    Carbon::setTestNow('2026-11-10');
    expect($this->service->isPeriodoAntecipacao(2027))->toBeTrue()
        ->and($this->service->isPeriodoAntecipacao(2028))->toBeFalse()
        ->and($this->service->isPeriodoAntecipacao(2026))->toBeFalse();

    Carbon::setTestNow('2027-01-01');
    expect($this->service->isPeriodoAntecipacao(2028))->toBeFalse();
});

// ---------- autorizarGerenciamento ----------

it('lança exceção contextual quando a agenda não está liberada', function () {
    $cong = novaCongregacao();

    $this->service->autorizarGerenciamento(liderDe($cong), 2027, $cong->id);
})->throws(AuthorizationException::class, 'A agenda deste ano não está liberada para sua congregação.');

it('não lança exceção quando o usuário pode gerenciar', function () {
    $cong = novaCongregacao();

    $this->service->autorizarGerenciamento(adminGeral(), 2027, $cong->id);

    expect(true)->toBeTrue();
});

// ---------- alterarModo ----------

it('impede não-admin de alterar o modo', function () {
    $cong = novaCongregacao();

    $this->service->alterarModo(liderDe($cong), 2027, ModoAgenda::Liberada);
})->throws(AuthorizationException::class, 'Somente o Administrador Geral');

it('rejeita ano inválido', function (int $ano) {
    $this->service->alterarModo(adminGeral(), $ano, ModoAgenda::Liberada);
})->with([[0], [10000]])->throws(InvalidArgumentException::class, 'O ano informado é inválido.');

it('cria o controle e registra histórico ao alterar o modo', function () {
    $admin = adminGeral();

    $controle = $this->service->alterarModo($admin, 2027, ModoAgenda::Liberada);

    expect($controle->modo)->toBe(ModoAgenda::Liberada)
        ->and($controle->alterado_por)->toBe($admin->id);

    $historico = HistoricoControleAgenda::query()->where('ano', 2027)->get();
    expect($historico)->toHaveCount(1)
        ->and($historico->first()->modo_anterior)->toBe(ModoAgenda::Bloqueada)
        ->and($historico->first()->modo_novo)->toBe(ModoAgenda::Liberada)
        ->and($historico->first()->alterado_por)->toBe($admin->id);
});

it('não grava histórico quando o modo informado é igual ao atual', function () {
    $admin = adminGeral();
    $this->service->alterarModo($admin, 2027, ModoAgenda::Liberada);

    $this->service->alterarModo($admin, 2027, ModoAgenda::Liberada);

    expect(HistoricoControleAgenda::query()->where('ano', 2027)->count())->toBe(1);
});

it('registra o modo anterior corretamente em alterações sucessivas', function () {
    $admin = adminGeral();
    $this->service->alterarModo($admin, 2027, ModoAgenda::Liberada);
    $this->service->alterarModo($admin, 2027, ModoAgenda::SomenteSede);

    $ultimo = HistoricoControleAgenda::query()->where('ano', 2027)->latest('id')->first();

    expect($ultimo->modo_anterior)->toBe(ModoAgenda::Liberada)
        ->and($ultimo->modo_novo)->toBe(ModoAgenda::SomenteSede);
});