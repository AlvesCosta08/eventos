<?php

namespace App\Domain\Eventos\Actions;

use App\Domain\Eventos\DTOs\CreateEventoDTO;
use App\Domain\Eventos\Services\EventoVideoStorage;
use App\Models\Evento;
use App\Models\User;

class CreateEventoAction
{
    public function __construct(private EventoVideoStorage $videos) {}

    public function execute(CreateEventoDTO $dto, User $user): Evento
    {
        if ($user->isLiderCongregacao()) {
            abort_if($user->congregacao_id === null, 403, 'Usuário sem congregação vinculada.');

            $dto = new CreateEventoDTO(
                evento: $dto->evento,
                tipo: $dto->tipo, // ✅ Mantendo o tipo
                dtEvento: $dto->dtEvento,
                congregacaoId: $user->congregacao_id,
                situacao: $dto->situacao,
                anotacoes: $dto->anotacoes,
                video: $dto->video, // ✅ Preserva o vídeo na reconstrução
            );
        }

        $evento = Evento::create([
            'evento'         => $dto->evento,
            'tipo'           => $dto->tipo, // ✅ Salvando no banco
            'anotacoes'      => $dto->anotacoes,
            'congregacao_id' => $dto->congregacaoId,
            'dt_evento'      => $dto->dtEvento,
            'situacao'       => $dto->situacao,
        ]);

        if ($dto->video !== null) {
            $this->videos->substituir($evento, $dto->video); // ✅ Grava o arquivo e atualiza video_path
        }

        return $evento;
    }
}