<?php

use App\Domain\Eventos\Enums\TipoEvento;
use App\Models\Evento;
use Illuminate\Support\Facades\Storage;

it('informa Campo e Congregação e publica link apenas no evento com vídeo cadastrado', function () {
    Storage::fake('public');
    $videoPath = 'eventos/videos/anuncio.mp4';
    Storage::disk('public')->put($videoPath, 'video-teste');

    $campo = Evento::factory()->create([
        'evento' => 'Evento de Campo',
        'tipo' => TipoEvento::Campo,
        'dt_evento' => now()->startOfMonth()->addDays(2),
        'video_path' => $videoPath,
    ]);
    Evento::factory()->create([
        'evento' => 'Evento de Congregação',
        'tipo' => TipoEvento::Congregacao,
        'dt_evento' => now()->startOfMonth()->addDays(3),
        'video_path' => null,
    ]);

    $this->get(route('calendario.publico'))
        ->assertOk()
        ->assertSee('data-tipo="Campo"', false)
        ->assertSee('data-tipo="Congregação"', false)
        ->assertSee('data-video-src="'.route('eventos.video', $campo).'"', false)
        ->assertSee('data-video-src=""', false)
        ->assertSee('id="modal-evento-tipo"', false)
        ->assertSee('id="modal-evento-video-link"', false)
        ->assertSee('Assistir vídeo em nova aba');

    $this->get(route('eventos.video', $campo))->assertOk();
});