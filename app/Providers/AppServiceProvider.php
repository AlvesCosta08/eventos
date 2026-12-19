<?php

namespace App\Providers;

use Illuminate\Support\Facades\Vite;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        ResetPassword::toMailUsing(function ($user, string $token): MailMessage {
            // Usa o endereço configurado, não o Host informado pelo visitante.
            $url = rtrim(config('app.url'), '/').route('password.reset', [
                'token' => $token,
                'email' => $user->getEmailForPasswordReset(),
            ], false);

            return (new MailMessage)
                ->subject('Redefinição de senha — ADTC2 Eventos')
                ->greeting('Olá!')
                ->line('Recebemos uma solicitação de redefinição da senha da sua conta.')
                ->action('Redefinir senha', $url)
                ->line('Este link expira em '.config('auth.passwords.'.config('auth.defaults.passwords').'.expire').' minutos.')
                ->line('Se você não solicitou a redefinição, ignore este e-mail.')
                ->salutation('Equipe ADTC2 Eventos');
        });

        // Ajuste temporario do Vite na hospedagem.
        if (app()->environment('production')) {
            Vite::createAssetPathsUsing(
                function (string $path, ?bool $secure = null): string {
                    $baseUrl = rtrim(
                        config('app.asset_url') ?: config('app.url'),
                        '/'
                    );

                    if (! str_ends_with($baseUrl, '/public')) {
                        $baseUrl .= '/public';
                    }

                    return $baseUrl.'/'.ltrim($path, '/');
                }
            );
        }
    }
}
