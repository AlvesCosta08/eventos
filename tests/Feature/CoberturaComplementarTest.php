<?php

use App\Domain\Agenda\Enums\ModoAgenda;
use App\Domain\Eventos\Enums\TipoEvento;
use App\Domain\Users\Enums\UserRole;
use App\Models\Congregacao;
use App\Models\ControleAgenda;
use App\Models\Evento;
use App\Models\HistoricoControleAgenda;
use App\Models\User;
use App\Providers\AppServiceProvider;
use App\Resolvers\UserResolver;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Vite;
use Illuminate\Support\Carbon;

uses(RefreshDatabase::class);

afterEach(fn () => Carbon::setTestNow());

function admCob(): User
{
    /** @var User */
    return User::factory()->admin()->create();
}

function lidCob(Congregacao $c): User
{
    /** @var User */
    return User::factory()->lider($c)->create();
}

/** @param array<string, mixed> $attrs */
function congCob(array $attrs = []): Congregacao
{
    /** @var Congregacao */
    return Congregacao::factory()->create($attrs);
}

/** @param array<string, mixed> $attrs */
function evCob(Congregacao $c, array $attrs = []): Evento
{
    /** @var Evento */
    return Evento::factory()->create(array_merge(['congregacao_id' => $c->id], $attrs));
}

// ---------- UserController: create / edit ----------

it('admin acessa o formulário de criação de usuário', function () {
    $this->actingAs(admCob())
        ->get(route('users.create'))
        ->assertOk()
        ->assertViewIs('users.form')
        ->assertViewHas('congregacoes')
        ->assertViewHas('user');
});

it('admin acessa o formulário de edição de usuário', function () {
    $alvo = lidCob(congCob());

    $this->actingAs(admCob())
        ->get(route('users.edit', $alvo))
        ->assertOk()
        ->assertViewIs('users.form')
        ->assertViewHas('user', fn (User $u) => $u->is($alvo));
});

it('líder não acessa os formulários de usuário', function () {
    $lider = lidCob(congCob());

    $this->actingAs($lider)->get(route('users.create'))->assertForbidden();
    $this->actingAs($lider)->get(route('users.edit', $lider))->assertForbidden();
});

// ---------- UserResolver ----------

it('UserResolver retorna o usuário autenticado no guard web', function () {
    $admin = admCob();
    $this->actingAs($admin);

    expect(UserResolver::resolve())->not->toBeNull()
        ->and(UserResolver::resolve()?->getAuthIdentifier())->toBe($admin->id);
});

it('UserResolver retorna null sem sessão', function () {
    expect(UserResolver::resolve())->toBeNull();
});

// ---------- TipoEvento ----------

it('TipoEvento retorna os labels corretos', function () {
    expect(TipoEvento::Campo->label())->toBe('Campo')
        ->and(TipoEvento::Congregacao->label())->toBe('Congregação');
});

// ---------- Models de agenda ----------

it('ControleAgenda relaciona responsável e histórico', function () {
    $admin = admCob();
    $controle = ControleAgenda::query()->create([
        'ano' => 2027, 'modo' => ModoAgenda::Liberada, 'alterado_por' => $admin->id,
    ]);
    HistoricoControleAgenda::query()->create([
        'controle_agenda_id' => $controle->id,
        'ano' => 2027,
        'modo_anterior' => ModoAgenda::Bloqueada,
        'modo_novo' => ModoAgenda::Liberada,
        'alterado_por' => $admin->id,
    ]);

    expect($controle->responsavel->id)->toBe($admin->id)
        ->and($controle->historico)->toHaveCount(1);
});

it('HistoricoControleAgenda relaciona controle e responsável e preenche created_at', function () {
    $admin = admCob();
    $controle = ControleAgenda::query()->create(['ano' => 2027, 'modo' => ModoAgenda::Liberada]);
    $h = HistoricoControleAgenda::query()->create([
        'controle_agenda_id' => $controle->id,
        'ano' => 2027,
        'modo_anterior' => ModoAgenda::Bloqueada,
        'modo_novo' => ModoAgenda::Liberada,
        'alterado_por' => $admin->id,
    ]);

    expect($h->controleAgenda->id)->toBe($controle->id)
        ->and($h->responsavel->id)->toBe($admin->id)
        ->and($h->created_at)->not->toBeNull();
});

// ---------- Congregacao ----------

it('Congregacao expõe usuários, eventos e isSede', function () {
    $sede = congCob(['is_sede' => true]);
    $comum = congCob(['is_sede' => false]);
    lidCob($sede);
    evCob($sede);

    expect($sede->usuarios)->toHaveCount(1)
        ->and($sede->eventos)->toHaveCount(1)
        ->and($sede->isSede())->toBeTrue()
        ->and($comum->isSede())->toBeFalse();
});

// ---------- Evento: scopes ----------

it('scopes futuros e proximos respeitam a data atual', function () {
    Carbon::setTestNow('2026-03-15');
    $c = congCob();
    evCob($c, ['dt_evento' => '2026-03-10']);
    $perto = evCob($c, ['dt_evento' => '2026-03-20']);
    $longe = evCob($c, ['dt_evento' => '2026-09-01']);

    expect(Evento::query()->futuros()->pluck('id')->all())->toBe([$perto->id, $longe->id])
        ->and(Evento::query()->proximos(30)->pluck('id')->all())->toBe([$perto->id]);
});

it('scope daCongregacao filtra pela congregação', function () {
    $a = congCob();
    $b = congCob();
    $ea = evCob($a);
    evCob($b);

    expect(Evento::query()->daCongregacao($a->id)->pluck('id')->all())->toBe([$ea->id]);
});

it('scope doMes retorna só eventos do mês informado', function () {
    $c = congCob();
    $dentro = evCob($c, ['dt_evento' => '2026-05-31']);
    evCob($c, ['dt_evento' => '2026-06-01']);
    evCob($c, ['dt_evento' => '2026-04-30']);

    $ids = Evento::query()->doMes(Carbon::parse('2026-05-10'))->pluck('id')->all();

    expect($ids)->toBe([$dentro->id]);
});

it('scope visivelPara devolve tudo a visualizador com congregação', function () {
    $c = congCob();
    evCob($c);
    evCob(congCob());

    /** @var User $visualizador */
    $visualizador = User::factory()->create([
        'role' => UserRole::Visualizador,
        'congregacao_id' => $c->id,
    ]);

    expect(Evento::query()->visivelPara($visualizador)->count())->toBe(2);
});

it('scope filter aplica busca, congregação, situação e período', function () {
    $c = congCob();
    $alvo = evCob($c, [
        'evento' => 'Batismo especial', 'anotacoes' => 'x', 'dt_evento' => '2026-05-10',
    ]);
    evCob($c, ['evento' => 'Outro', 'anotacoes' => 'palavra-chave', 'dt_evento' => '2026-05-11']);
    evCob($c, ['evento' => 'Fora', 'anotacoes' => 'y', 'dt_evento' => '2026-08-01']);

    $porNome = Evento::query()->filter(['busca' => 'Batismo'])->pluck('id')->all();
    $porNota = Evento::query()->filter(['busca' => 'palavra-chave'])->count();
    $porPeriodo = Evento::query()
        ->filter(['de' => '2026-05-01', 'ate' => '2026-05-31', 'congregacao_id' => $c->id])
        ->count();

    expect($porNome)->toBe([$alvo->id])
        ->and($porNota)->toBe(1)
        ->and($porPeriodo)->toBe(2);
});

// ---------- AppServiceProvider (branch de produção) ----------

it('em produção o Vite monta o caminho de assets com /public/', function () {
    config(['app.url' => 'https://exemplo.com/eventos', 'app.asset_url' => null]);
    app()->detectEnvironment(fn () => 'production');

    (new AppServiceProvider(app()))->boot();

    $prop = new ReflectionProperty(Vite::class, 'assetPathResolver');
    $resolver = $prop->getValue(app(Vite::class));

    expect($resolver)->toBeCallable()
        ->and($resolver('build/app.css'))->toBe('https://exemplo.com/eventos/public/build/app.css');
});