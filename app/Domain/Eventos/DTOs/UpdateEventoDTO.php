<?php

namespace App\Domain\Eventos\DTOs;

use App\Domain\Eventos\Enums\SituacaoEvento;
use App\Domain\Eventos\Enums\TipoEvento; // ✅ Importado
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;

class UpdateEventoDTO
{
    public function __construct(
        public readonly string $evento,
        public readonly TipoEvento $tipo, // ✅ Adicionado
        public readonly Carbon $dtEvento,
        public readonly int $congregacaoId,
        public readonly SituacaoEvento $situacao,
        public readonly ?string $anotacoes = null,
        public readonly ?UploadedFile $video = null,
        public readonly bool $removerVideo = false,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            evento: (string) $data['evento'],
            tipo: $data['tipo'] instanceof TipoEvento // ✅ Adicionado
                ? $data['tipo'] 
                : TipoEvento::from($data['tipo']),
            dtEvento: Carbon::parse($data['dt_evento']),
            congregacaoId: (int) $data['congregacao_id'],
            situacao: $data['situacao'] instanceof SituacaoEvento 
                ? $data['situacao'] 
                : SituacaoEvento::from($data['situacao']),
            anotacoes: isset($data['anotacoes']) ? (string) $data['anotacoes'] : null,
            video: ($data['video'] ?? null) instanceof UploadedFile
                ? $data['video']
                : null,
            removerVideo: filter_var($data['remover_video'] ?? false, FILTER_VALIDATE_BOOLEAN),
        );
    }
}