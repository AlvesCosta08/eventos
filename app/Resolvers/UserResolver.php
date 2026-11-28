<?php

namespace App\Resolvers;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Auth;
use OwenIt\Auditing\Contracts\UserResolver as UserResolverContract;

class UserResolver implements UserResolverContract
{
    /**
     * Resolve o usuário autenticado para auditoria.
     *
     * Retorna o modelo do usuário (Authenticatable) ou null
     * se não houver sessão ativa no guard 'web'.
     */
    public static function resolve(): ?Authenticatable
    {
        return Auth::guard('web')->user();
    }
}