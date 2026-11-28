<?php

declare(strict_types=1);

namespace App\Domain\Agenda\DTOs;

use App\Domain\Agenda\Enums\ModoAgenda;

final readonly class AlterarModoAgendaDTO
{
    public function __construct(
        public int $ano,
        public ModoAgenda $novoModo,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            ano: (int) $data['ano'],
            novoModo: ModoAgenda::from((string) $data['modo']),
        );
    }
}