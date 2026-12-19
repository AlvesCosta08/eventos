<?php

use App\Domain\Users\Enums\UserRole;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;

it('mostra o link de recuperação na tela de login', function () {
    $this->get(route('login'))->assertOk()->assertSee('Esqueci minha senha');
    $this->get(route('password.request'))->assertOk();
});

it('envia o link de recuperação sem revelar se a conta existe', function () {
    Notification::fake();
    $user = User::factory()->create();

    $known = $this->post(route('password.email'), ['email' => $user->email]);
    $status = session('status');
    $known->assertSessionHas('status');
    Notification::assertSentTo($user, ResetPassword::class);

    $this->post(route('password.email'), ['email' => 'unknown@example.com'])
        ->assertSessionHas('status', $status);
    Notification::assertCount(1);
});

it('gera link usando o APP_URL com subdiretório', function () {
    $user = User::factory()->create();
    config(['app.url' => 'https://example.com/sistemas/eventos/public']);
    $notification = new ResetPassword('token-de-teste');
    $mail = $notification->toMail($user);

    expect($mail->actionUrl)
        ->toStartWith('https://example.com/sistemas/eventos/public/redefinir-senha/token-de-teste?')
        ->toContain('email=');
});

it('redefine a senha com token válido e impede reutilização', function () {
    $user = User::factory()->create(['password' => 'senha-antiga']);
    $token = Password::createToken($user);
    $data = [
        'email' => $user->email, 'token' => $token,
        'password' => 'nova-senha-123', 'password_confirmation' => 'nova-senha-123',
    ];

    $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))
        ->assertOk()->assertHeader('Referrer-Policy', 'no-referrer');
    $this->post(route('password.store'), $data)->assertRedirect(route('login'));
    expect(Hash::check('nova-senha-123', $user->fresh()->password))->toBeTrue();
    expect(Password::tokenExists($user, $token))->toBeFalse();
    $this->post(route('password.store'), $data)->assertSessionHasErrors('email');
    $this->assertGuest();
});

it('rejeita token inválido ou expirado', function () {
    $user = User::factory()->create(['password' => 'senha-antiga']);
    $data = [
        'email' => $user->email, 'token' => 'invalido',
        'password' => 'nova-senha-123', 'password_confirmation' => 'nova-senha-123',
    ];
    $this->post(route('password.store'), $data)->assertSessionHasErrors('email');
    $data['token'] = Password::createToken($user);
    $this->travel(61)->minutes();
    $this->post(route('password.store'), $data)->assertSessionHasErrors('email');
    expect(Hash::check('senha-antiga', $user->fresh()->password))->toBeTrue();
});

it('rejeita confirmação divergente na recuperação', function () {
    $user = User::factory()->create();
    $this->post(route('password.store'), [
        'email' => $user->email, 'token' => Password::createToken($user),
        'password' => 'nova-senha-123', 'password_confirmation' => 'outra-senha',
    ])->assertSessionHasErrors('password');
});

it('protege a alteração de senha por autenticação', function () {
    $this->get(route('password.edit'))->assertRedirect(route('login'));
    $this->put(route('password.update'), [])->assertRedirect(route('login'));
});

it('permite ao visualizador alterar apenas a própria senha e sair', function () {
    $user = User::factory()->create(['role' => UserRole::Visualizador, 'password' => 'senha-antiga']);
    $other = User::factory()->create(['password' => 'senha-outro']);
    $token = Password::createToken($user);
    $this->actingAs($user)->get(route('password.edit'))->assertOk();
    $this->put(route('password.update'), [
        'user_id' => $other->id, 'current_password' => 'senha-antiga',
        'password' => 'nova-senha-123', 'password_confirmation' => 'nova-senha-123',
    ])->assertRedirect(route('login'));
    $this->assertGuest();
    expect(Hash::check('nova-senha-123', $user->fresh()->password))->toBeTrue();
    expect(Hash::check('senha-outro', $other->fresh()->password))->toBeTrue();
    expect(Password::tokenExists($user, $token))->toBeFalse();
});

it('rejeita senha atual incorreta e confirmação divergente', function () {
    $user = User::factory()->create(['password' => 'senha-antiga']);
    $this->actingAs($user)->put(route('password.update'), [
        'current_password' => 'errada', 'password' => 'nova-senha-123',
        'password_confirmation' => 'nova-senha-123',
    ])->assertSessionHasErrors('current_password');
    $this->put(route('password.update'), [
        'current_password' => 'senha-antiga', 'password' => 'nova-senha-123',
        'password_confirmation' => 'diferente',
    ])->assertSessionHasErrors('password');
    expect(Hash::check('senha-antiga', $user->fresh()->password))->toBeTrue();
});

it('limita pedidos repetidos de recuperação', function () {
    Notification::fake();
    for ($i = 0; $i < 5; $i++) {
        $this->post(route('password.email'), ['email' => 'unknown@example.com'])->assertRedirect();
    }
    $this->post(route('password.email'), ['email' => 'unknown@example.com'])->assertStatus(429);
});

it('administrador altera a senha de outro usuário com confirmação', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create(['role' => UserRole::Visualizador, 'password' => 'senha-antiga']);
    $token = Password::createToken($user);
    $data = [
        'name' => $user->name, 'email' => $user->email,
        'role' => UserRole::Visualizador->value,
        'password' => 'nova-senha-123',
    ];

    $this->actingAs($admin)->put(route('users.update', $user), $data)
        ->assertSessionHasErrors('password');
    expect(Hash::check('senha-antiga', $user->fresh()->password))->toBeTrue();
    $data['password_confirmation'] = $data['password'];
    $this->put(route('users.update', $user), $data)->assertRedirect(route('users.index'));
    expect(Hash::check('nova-senha-123', $user->fresh()->password))->toBeTrue();
    expect(Password::tokenExists($user, $token))->toBeFalse();
    $this->assertAuthenticatedAs($admin);

    $hash = $user->fresh()->password;
    unset($data['password'], $data['password_confirmation']);
    $this->put(route('users.update', $user), $data)->assertRedirect(route('users.index'));
    expect($user->fresh()->password)->toBe($hash);
});

it('revoga sessões em banco somente do usuário afetado', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();
    $token = Password::createToken($user);
    config(['session.driver' => 'database']);
    foreach ([$user, $other] as $account) {
        \Illuminate\Support\Facades\DB::table('sessions')->insert([
            'id' => 'session-'.$account->id,
            'user_id' => $account->id,
            'payload' => '',
            'last_activity' => now()->timestamp,
        ]);
    }
    app(\App\Domain\Users\Actions\RevokeUserAccessAction::class)->execute($user);
    $this->assertDatabaseMissing('sessions', ['user_id' => $user->id]);
    $this->assertDatabaseHas('sessions', ['user_id' => $other->id]);
    expect(Password::tokenExists($user, $token))->toBeFalse();
});
