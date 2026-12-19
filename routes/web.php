<?php

use App\Http\Controllers\AuditController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CalendarioPublicoController;
use App\Http\Controllers\ControleAgendaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\EventoVideoController;
use App\Http\Controllers\FotoUsuarioController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Página pública — Calendário de eventos
|--------------------------------------------------------------------------
| Qualquer visitante pode visualizar o calendário sem autenticação.
*/
Route::get('/', [CalendarioPublicoController::class, 'index'])
    ->name('calendario.publico');

/*
|--------------------------------------------------------------------------
| Vídeo público do evento
|--------------------------------------------------------------------------
| Qualquer visitante pode assistir ao vídeo do anúncio, sem login.
| A entrega é feita por rota (não por /storage) para funcionar no
| subdiretório /public/ da hospedagem e suportar Range (Safari/iOS).
*/
Route::get('/eventos/{evento}/video', [EventoVideoController::class, 'show'])
    ->name('eventos.video');

/*
|--------------------------------------------------------------------------
| Autenticação
|--------------------------------------------------------------------------
| Apenas visitantes não autenticados acessam o formulário de login.
*/
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');

    Route::get('/esqueci-minha-senha', [PasswordController::class, 'forgot'])
        ->name('password.request');

    Route::post('/esqueci-minha-senha', [PasswordController::class, 'send'])
        ->middleware('throttle:5,1,password-email:')
        ->name('password.email');

    Route::get('/redefinir-senha/{token}', [PasswordController::class, 'showReset'])
        ->name('password.reset');

    Route::post('/redefinir-senha', [PasswordController::class, 'reset'])
        ->middleware('throttle:5,1,password-reset:')
        ->name('password.store');
});

/*
|--------------------------------------------------------------------------
| Área administrativa — Acesso autenticado
|--------------------------------------------------------------------------
| Dashboard, eventos e usuários permanecem protegidos.
*/
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/minha-senha', [PasswordController::class, 'edit'])
        ->name('password.edit');

    Route::put('/minha-senha', [PasswordController::class, 'update'])
        ->middleware('throttle:5,1,password-change:')
        ->name('password.update');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Gestão de eventos
    |--------------------------------------------------------------------------
    */
    Route::resource('eventos', EventoController::class)
        ->except(['show']);

    /*
    |--------------------------------------------------------------------------
    | Gestão de usuários
    |--------------------------------------------------------------------------
    */
    Route::resource('users', UserController::class)
        ->except(['show']);

    /*
    |--------------------------------------------------------------------------
    | Fotografias dos usuários
    |--------------------------------------------------------------------------
    | Acesso autenticado.
    | As permissões são verificadas no Controller e no Form Request.
    | As imagens são entregues por rota protegida.
    */
    Route::prefix('users/{user}/foto')
        ->name('usuarios.foto.')
        ->controller(FotoUsuarioController::class)
        ->group(function () {

            Route::get('/', 'show')
                ->name('show');

            Route::put('/', 'update')
                ->name('update');

            Route::delete('/', 'destroy')
                ->name('destroy');
        });

    /*
    |--------------------------------------------------------------------------
    | RN-001 — Controle da Agenda Anual
    |--------------------------------------------------------------------------
    | Acesso exclusivo do Administrador Geral.
    | A autorização é verificada no ControleAgendaController.
    */
    Route::get('/controle-agenda', [
        ControleAgendaController::class,
        'index',
    ])->name('controle-agenda.index');

    Route::put('/controle-agenda/{ano}', [
        ControleAgendaController::class,
        'update',
    ])
        ->whereNumber('ano')
        ->name('controle-agenda.update');

    /*
    |--------------------------------------------------------------------------
    | Auditoria do Sistema
    |--------------------------------------------------------------------------
    | Histórico de alterações (Criado, Atualizado, Deletado).
    | A autorização (Admin Geral) é verificada no AuditController.
    */
    Route::get('/auditoria', [AuditController::class, 'index'])
        ->name('auditoria.index');

});