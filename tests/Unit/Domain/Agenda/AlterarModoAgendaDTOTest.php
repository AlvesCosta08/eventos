<?php

use App\Domain\Agenda\DTOs\AlterarModoAgendaDTO;
use App\Domain\Agenda\Enums\ModoAgenda;

it('converte ano e modo em tipos fortes', function () {
    $modo = ModoAgenda::cases()[0];

    $dto = AlterarModoAgendaDTO::fromArray([
        'ano'  => '2027',
        'modo' => $modo->value,
    ]);

    expect($dto->ano)->toBe(2027)
        ->and($dto->novoModo)->toBe($modo);
});

it('rejeita modo inválido', function () {
    AlterarModoAgendaDTO::fromArray(['ano' => 2027, 'modo' => 'inexistente']);
})->throws(ValueError::class);