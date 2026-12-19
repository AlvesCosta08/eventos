<?php

declare(strict_types=1);

namespace App\Domain\Eventos\Services;

use App\Models\Evento;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class EventoVideoStorage
{
    private const DISK = 'public';

    private const DIRETORIO = 'eventos/videos';

    /**
     * Grava o novo vídeo e só depois apaga o antigo (um vídeo por evento).
     */
    public function substituir(Evento $evento, UploadedFile $arquivo): void
    {
        $antigo = $evento->video_path;

        $novo = $arquivo->store(self::DIRETORIO, self::DISK);

        $evento->update(['video_path' => $novo]);

        $this->apagarArquivo($antigo);
    }

    public function remover(Evento $evento): void
    {
        $antigo = $evento->video_path;

        $evento->update(['video_path' => null]);

        $this->apagarArquivo($antigo);
    }

    public function apagarArquivo(?string $caminho): void
    {
        if ($caminho !== null && $caminho !== '') {
            Storage::disk(self::DISK)->delete($caminho);
        }
    }
}