<?php

use App\Models\Congregacao;
use App\Models\Evento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(fn () => Storage::fake('public'));

afterEach(fn () => Carbon::setTestNow());

function admVid(): User
{
    /** @var User */
    return User::factory()->admin()->create();
}

function lidVid(Congregacao $c): User
{
    /** @var User */
    return User::factory()->lider($c)->create();
}

function congVid(): Congregacao
{
    /** @var Congregacao */
    return Congregacao::factory()->create();
}

/** @param array<string, mixed> $extra
 *  @return array<string, mixed> */
function payloadVid(Congregacao $c, array $extra = []): array
{
    return array_merge([
        'evento' => 'Evento com vídeo',
        'tipo' => 'congregacao',
        'congregacao_id' => $c->id,
        'dt_evento' => '2027-06-15',
        'situacao' => 'agendado',
    ], $extra);
}

function videoFake(string $nome = 'anuncio.mp4', int $kb = 2048, string $mime = 'video/mp4'): UploadedFile
{
    return UploadedFile::fake()->create($nome, $kb, $mime);
}

function eventoComVideoVid(Congregacao $c): Evento
{
    Storage::disk('public')->put('eventos/videos/antigo.mp4', 'conteudo');

    /** @var Evento */
    return Evento::factory()->create([
        'congregacao_id' => $c->id,
        'dt_evento' => '2027-06-15',
        'video_path' => 'eventos/videos/antigo.mp4',
    ]);
}

// ---------- Etapa A: coluna ----------

it('persiste video_path no evento', function () {
    $evento = Evento::factory()->create([
        'congregacao_id' => congVid()->id,
        'video_path' => 'eventos/videos/x.mp4',
    ]);

    expect($evento->refresh()->video_path)->toBe('eventos/videos/x.mp4');
});

// ---------- Etapa B: validação ----------

it('aceita evento sem vídeo (campo opcional)', function () {
    $this->actingAs(admVid())
        ->post(route('eventos.store'), payloadVid(congVid()))
        ->assertRedirect(route('eventos.index'));

    expect(Evento::query()->firstOrFail()->video_path)->toBeNull();
});

it('rejeita arquivo que não é vídeo MP4 ou WebM', function () {
    $this->actingAs(admVid())
        ->post(route('eventos.store'), payloadVid(congVid(), [
            'video' => videoFake('script.exe', 100, 'application/x-msdownload'),
        ]))
        ->assertSessionHasErrors('video');

    expect(Evento::query()->count())->toBe(0);
});

it('rejeita vídeo acima de 5 MB', function () {
    $this->actingAs(admVid())
        ->post(route('eventos.store'), payloadVid(congVid(), [
            'video' => videoFake('grande.mp4', 5121),
        ]))
        ->assertSessionHasErrors('video');
});

it('aceita vídeo no limite de 5 MB', function () {
    $this->actingAs(admVid())
        ->post(route('eventos.store'), payloadVid(congVid(), [
            'video' => videoFake('limite.mp4', 5120),
        ]))
        ->assertRedirect(route('eventos.index'));

    expect(Evento::query()->firstOrFail()->video_path)->not->toBeNull();
});

it('rejeita substituição acima de 5 MB e mantém o vídeo existente', function () {
    $c = congVid();
    $evento = eventoComVideoVid($c);

    $this->actingAs(admVid())
        ->put(route('eventos.update', $evento), payloadVid($c, [
            'video' => videoFake('grande.mp4', 5121),
        ]))
        ->assertSessionHasErrors('video');

    expect($evento->refresh()->video_path)->toBe('eventos/videos/antigo.mp4');
    Storage::disk('public')->assertExists('eventos/videos/antigo.mp4');
});

// ---------- Etapa C: gravação no cadastro ----------

it('cria evento com vídeo e grava o arquivo no disco', function () {
    $this->actingAs(admVid())
        ->post(route('eventos.store'), payloadVid(congVid(), ['video' => videoFake()]))
        ->assertRedirect(route('eventos.index'));

    $evento = Evento::query()->firstOrFail();

    expect($evento->video_path)->not->toBeNull();
    Storage::disk('public')->assertExists((string) $evento->video_path);
});

// ---------- Etapa D: edição ----------

it('substituir o vídeo apaga o arquivo antigo', function () {
    $c = congVid();
    $evento = eventoComVideoVid($c);

    $this->actingAs(admVid())
        ->put(route('eventos.update', $evento), payloadVid($c, [
            'video' => videoFake('novo.mp4'),
        ]))
        ->assertRedirect(route('eventos.index'));

    $evento->refresh();

    expect($evento->video_path)->not->toBe('eventos/videos/antigo.mp4');
    Storage::disk('public')->assertMissing('eventos/videos/antigo.mp4');
    Storage::disk('public')->assertExists((string) $evento->video_path);
});

it('editar sem enviar vídeo mantém o vídeo atual', function () {
    $c = congVid();
    $evento = eventoComVideoVid($c);

    $this->actingAs(admVid())
        ->put(route('eventos.update', $evento), payloadVid($c, ['evento' => 'Título novo']))
        ->assertRedirect(route('eventos.index'));

    expect($evento->refresh()->video_path)->toBe('eventos/videos/antigo.mp4');
    Storage::disk('public')->assertExists('eventos/videos/antigo.mp4');
});

it('remover_video apaga o arquivo e zera o campo', function () {
    $c = congVid();
    $evento = eventoComVideoVid($c);

    $this->actingAs(admVid())
        ->put(route('eventos.update', $evento), payloadVid($c, ['remover_video' => '1']))
        ->assertRedirect(route('eventos.index'));

    expect($evento->refresh()->video_path)->toBeNull();
    Storage::disk('public')->assertMissing('eventos/videos/antigo.mp4');
});

// ---------- Etapa E: entrega pública ----------

it('serve o vídeo sem login', function () {
    $evento = eventoComVideoVid(congVid());

    $this->get(route('eventos.video', $evento))
        ->assertOk()
        ->assertHeader('Accept-Ranges', 'bytes');
});

it('retorna 404 quando o evento não tem vídeo', function () {
    /** @var Evento $evento */
    $evento = Evento::factory()->create([
        'congregacao_id' => congVid()->id,
        'video_path' => null,
    ]);

    $this->get(route('eventos.video', $evento))->assertNotFound();
});

it('retorna 404 quando o arquivo não existe no disco', function () {
    /** @var Evento $evento */
    $evento = Evento::factory()->create([
        'congregacao_id' => congVid()->id,
        'video_path' => 'eventos/videos/inexistente.mp4',
    ]);

    $this->get(route('eventos.video', $evento))->assertNotFound();
});

// ---------- Líder: upload de vídeo ----------

it('líder cria evento com vídeo na própria congregação', function () {
    Carbon::setTestNow('2026-11-15'); // dentro da janela de antecipação (nov/dez)

    $c = congVid();
    $lider = lidVid($c);

    $this->actingAs($lider)
        ->post(route('eventos.store'), payloadVid($c, [
            'video' => videoFake('lider.mp4'),
        ]))
        ->assertRedirect(route('eventos.index'));

    $evento = Evento::query()->firstOrFail();

    expect($evento->congregacao_id)->toBe($c->id)
        ->and($evento->video_path)->not->toBeNull();

    Storage::disk('public')->assertExists((string) $evento->video_path);
});

it('líder substitui o vídeo de um evento da própria congregação', function () {
    Carbon::setTestNow('2026-11-15');

    $c = congVid();
    $lider = lidVid($c);
    $evento = eventoComVideoVid($c);

    $this->actingAs($lider)
        ->put(route('eventos.update', $evento), payloadVid($c, [
            'video' => videoFake('novo-lider.mp4'),
        ]))
        ->assertRedirect(route('eventos.index'));

    $evento->refresh();

    expect($evento->video_path)->not->toBe('eventos/videos/antigo.mp4');
    Storage::disk('public')->assertMissing('eventos/videos/antigo.mp4');
    Storage::disk('public')->assertExists((string) $evento->video_path);
});