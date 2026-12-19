<?php

namespace App\Http\Controllers;

use App\Domain\Users\Actions\RevokeUserAccessAction;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class PasswordController extends Controller
{
    public function forgot(): View
    {
        return view('auth.forgot-password');
    }

    public function send(Request $request): RedirectResponse
    {
        $credentials = $request->validate(['email' => ['required', 'email', 'max:150']]);

        try {
            // Tokens de recuperação não devem ser enviados para o log em produção.
            if (app()->environment('production') && in_array(config('mail.default'), ['log', 'array', 'failover'], true)) {
                Log::warning('Recuperação de senha: configure um transporte de e-mail real.');
            } else {
                Password::sendResetLink($credentials);
            }
        } catch (TransportExceptionInterface $exception) {
            // Não registrar a mensagem da exceção: ela pode conter dados do SMTP.
            Log::warning('Falha no transporte de e-mail de recuperação de senha.');
        }

        // A resposta é igual para contas existentes e inexistentes.
        return back()->with('status', 'Se o e-mail estiver cadastrado, você receberá as instruções para redefinir sua senha. Confira também a caixa de spam.');
    }

    public function showReset(Request $request, string $token): Response
    {
        return response()->view('auth.reset-password', [
            'token' => $token,
            'email' => is_string($request->query('email')) ? $request->query('email') : '',
        ])->header('Referrer-Policy', 'no-referrer')
            ->header('Cache-Control', 'no-store');
    }

    public function reset(Request $request, RevokeUserAccessAction $revoke): RedirectResponse
    {
        $credentials = $request->validate([
            'token' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:150'],
            'password' => $this->passwordRules(),
        ]);

        $status = Password::reset($credentials, function (User $user, string $password) use ($revoke): void {
            DB::transaction(function () use ($user, $password, $revoke): void {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();
                $revoke->execute($user);
            });

            event(new PasswordReset($user));
        });

        if ($status !== Password::PASSWORD_RESET) {
            return back()->withErrors(['email' => 'Link inválido ou expirado. Solicite uma nova recuperação.'])
                ->withInput($request->only('email'));
        }

        $request->session()->regenerate();

        return redirect()->route('login')->with('status', 'Senha redefinida com sucesso. Entre com sua nova senha.');
    }

    public function edit(): View
    {
        return view('auth.change-password');
    }

    public function update(Request $request, RevokeUserAccessAction $revoke): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => [...$this->passwordRules(), 'different:current_password'],
        ], [
            'current_password.current_password' => 'A senha atual está incorreta.',
            'password.different' => 'A nova senha deve ser diferente da senha atual.',
        ]);

        $user = $request->user();

        DB::transaction(function () use ($user, $data, $revoke): void {
            $user->forceFill([
                'password' => Hash::make($data['password']),
                'remember_token' => Str::random(60),
            ])->save();
            $revoke->execute($user);
        });

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Senha alterada com sucesso. Entre novamente com sua nova senha.');
    }

    private function passwordRules(): array
    {
        return ['required', 'string', 'min:8', 'max:72', 'confirmed', function ($attribute, $value, $fail): void {
            if (is_string($value) && strlen($value) > 72) {
                $fail('A senha deve conter no máximo 72 bytes.');
            }
        }];
    }
}
