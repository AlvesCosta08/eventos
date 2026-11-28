<?php

use App\Domain\Agenda\Services\ControleAgendaService;
use App\Domain\Users\Enums\UserRole;
use App\Models\Congregacao;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->congregacao = Congregacao::factory()->create();

    $this->lider = User::factory()->create();
    $this->lider->forceFill([
        'role'           => UserRole::LiderCongregacao,
        'congregacao_id' => $this->congregacao->id,
    ])->save();

    $this->servico = app(ControleAgendaService::class);
});

/*
 * =========================================================================
 * RN-002: Antecipação da agenda do ano seguinte (novembro e dezembro)
 * =========================================================================
 */

it('libera o ano seguinte para lideres em novembro e dezembro', function (string $data) {
    $this->travelTo(Carbon::parse($data));

    $pode = $this->servico->podeGerenciar(
        $this->lider,
        2027,
        (int) $this->lider->congregacao_id
    );

    expect($pode)->toBeTrue();
})->with(['2026-11-01', '2026-12-31']);

it('bloqueia o ano seguinte fora do periodo de antecipacao', function () {
    $this->travelTo(Carbon::parse('2026-10-31'));

    $pode = $this->servico->podeGerenciar(
        $this->lider,
        2027,
        (int) $this->lider->congregacao_id
    );

    expect($pode)->toBeFalse();
});

it('nao libera dois anos a frente mesmo em dezembro', function () {
    $this->travelTo(Carbon::parse('2026-12-15'));

    $pode = $this->servico->podeGerenciar(
        $this->lider,
        2028,
        (int) $this->lider->congregacao_id
    );

    expect($pode)->toBeFalse();
});

it('volta a bloquear em janeiro quando o modo configurado e bloqueada', function () {
    $this->travelTo(Carbon::parse('2027-01-01'));

    $pode = $this->servico->podeGerenciar(
        $this->lider,
        2027,
        (int) $this->lider->congregacao_id
    );

    expect($pode)->toBeFalse();
});

it('admin geral sempre pode gerenciar independente do periodo', function () {
    $this->travelTo(Carbon::parse('2026-06-15'));

    $admin = User::factory()->create();
    $admin->forceFill(['role' => UserRole::AdminGeral])->save();

    $pode = $this->servico->podeGerenciar(
        $admin,
        2030,
        (int) $this->congregacao->id
    );

    expect($pode)->toBeTrue();
});