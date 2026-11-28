<?php

use App\Domain\Agenda\Enums\ModoAgenda;
use App\Domain\Eventos\Actions\DeleteEventoAction;
use App\Models\Congregacao;
use App\Models\ControleAgenda;
use App\Models\Evento;
use App\Models\User;
use App\Policies\EventoPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

/** Helpers: ajuste aos states reais das suas factories. */
function adminCrud(): User
{
    /** @var User */
    return User::factory()->admin()->create();
}

function liderCrud(Congregacao $congregacao): User
{
    /** @var User */
    return User::factory()->lider($congregacao)->create();
}

/** @param array<string, mixed> $attrs */
function congregacaoCrud(array $attrs = []): Congregacao
{
    /** @var Congregacao */
    return Congregacao::factory()->create($attrs);
}

/** @param array<string, mixed> $attrs */
function eventoCrud(Congregacao $congregacao, array $attrs = []): Evento
{
    /** @var Evento */
    return Evento::factory()->create(array_merge(
        ['congregacao_id' => $congregacao->id],
        $attrs
    ));
}

function liberarAno(int $ano): void
{
    ControleAgenda::query()->create(['ano' => $ano, 'modo' => ModoAgenda::Liberada]);
}

// ---------- create ----------

it('admin acessa o formulário de criação de evento', function () {
    congregacaoCrud();

    $this->actingAs(adminCrud())
        ->get(route('eventos.create'))
        ->assertOk()
        ->assertViewIs('eventos.form')
        ->assertViewHas('congregacoes')
        ->assertViewHas('evento');
});

it('líder acessa o formulário de criação com a própria congregação pré-selecionada', function () {
    $cong = congregacaoCrud();

    $this->actingAs(liderCrud($cong))
        ->get(route('eventos.create'))
        ->assertOk()
        ->assertViewHas('evento', fn (Evento $e) => $e->congregacao_id === $cong->id);
});

it('visitante é redirecionado ao tentar abrir o formulário de criação', function () {
    $this->get(route('eventos.create'))->assertRedirect();
});

// ---------- edit (RN-001: depende do ano do evento) ----------

it('admin acessa o formulário de edição de qualquer evento', function () {
    $evento = eventoCrud(congregacaoCrud());

    $this->actingAs(adminCrud())
        ->get(route('eventos.edit', $evento))
        ->assertOk()
        ->assertViewIs('eventos.form')
        ->assertViewHas('evento', fn (Evento $e) => $e->is($evento));
});

it('líder acessa o formulário de edição de evento da própria congregação com o ano liberado', function () {
    $cong = congregacaoCrud();
    $evento = eventoCrud($cong, ['dt_evento' => '2027-06-15']);
    liberarAno(2027);

    $this->actingAs(liderCrud($cong))
        ->get(route('eventos.edit', $evento))
        ->assertOk();
});

it('líder não edita evento da própria congregação quando o ano está bloqueado', function () {
    $cong = congregacaoCrud();
    $evento = eventoCrud($cong, ['dt_evento' => '2025-06-15']);

    $this->actingAs(liderCrud($cong))
        ->get(route('eventos.edit', $evento))
        ->assertForbidden();
});

it('líder não acessa o formulário de edição de evento de outra congregação', function () {
    $minha = congregacaoCrud();
    $outra = congregacaoCrud();
    $evento = eventoCrud($outra, ['dt_evento' => '2027-06-15']);
    liberarAno(2027);

    $this->actingAs(liderCrud($minha))
        ->get(route('eventos.edit', $evento))
        ->assertForbidden();
});

// ---------- destroy (RN-003: exclusão exclusiva do Admin Geral) ----------

it('admin exclui um evento', function () {
    $evento = eventoCrud(congregacaoCrud());

    $this->actingAs(adminCrud())
        ->delete(route('eventos.destroy', $evento))
        ->assertRedirect(route('eventos.index'))
        ->assertSessionHas('success', 'Evento excluído com sucesso.');

    expect(Evento::query()->whereKey($evento->id)->exists())->toBeFalse();
});

it('líder não exclui evento, mesmo da própria congregação', function () {
    $cong = congregacaoCrud();
    $evento = eventoCrud($cong);

    $this->actingAs(liderCrud($cong))
        ->delete(route('eventos.destroy', $evento))
        ->assertForbidden();

    expect(Evento::query()->whereKey($evento->id)->exists())->toBeTrue();
});

it('líder não exclui evento de outra congregação', function () {
    $minha = congregacaoCrud();
    $outra = congregacaoCrud();
    $evento = eventoCrud($outra);

    $this->actingAs(liderCrud($minha))
        ->delete(route('eventos.destroy', $evento))
        ->assertForbidden();

    expect(Evento::query()->whereKey($evento->id)->exists())->toBeTrue();
});

// ---------- DeleteEventoAction ----------

it('DeleteEventoAction remove o evento', function () {
    $evento = eventoCrud(congregacaoCrud());

    (new DeleteEventoAction())->execute($evento);

    expect(Evento::withoutGlobalScopes()->whereKey($evento->id)->exists())->toBeFalse();
});

// ---------- EventoPolicy::view ----------

it('view: admin vê qualquer evento e líder só o da própria congregação', function () {
    $minha = congregacaoCrud();
    $outra = congregacaoCrud();
    $policy = app(EventoPolicy::class);

    $eventoMeu = eventoCrud($minha);
    $eventoOutro = eventoCrud($outra);
    $lider = liderCrud($minha);

    expect($policy->view(adminCrud(), $eventoOutro))->toBeTrue()
        ->and($policy->view($lider, $eventoMeu))->toBeTrue()
        ->and($policy->view($lider, $eventoOutro))->toBeFalse();
});

// ---------- AuditController ----------

it('admin visualiza a página de auditoria', function () {
    $this->actingAs(adminCrud())
        ->get(route('auditoria.index'))
        ->assertOk()
        ->assertViewIs('audits.index')
        ->assertViewHas('audits');
});

it('líder não visualiza a página de auditoria', function () {
    $this->actingAs(liderCrud(congregacaoCrud()))
        ->get(route('auditoria.index'))
        ->assertForbidden();
});