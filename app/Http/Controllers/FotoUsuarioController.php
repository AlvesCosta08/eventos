<?php

namespace App\Http\Controllers;

use App\Actions\Usuarios\GerenciarFotoUsuario;
use App\Http\Requests\FotoUsuarioRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FotoUsuarioController extends Controller
{
    public function show(Request $request, User $user)
    {
        $autenticado = $request->user();

        abort_unless(
            $autenticado->is($user)
            || $autenticado->can('view', $user)
            || $autenticado->can('update', $user),
            403
        );

        $disk = Storage::disk('local');

        abort_unless(
            $user->foto && $disk->exists($user->foto),
            404
        );

        return $disk->response(
            $user->foto,
            null,
            [
                'Content-Type' => 'image/webp',
                'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    public function update(
        FotoUsuarioRequest $request,
        User $user,
        GerenciarFotoUsuario $action
    ) {
        $action->salvar(
            $user,
            $request->file('foto')
        );

        return back()->with(
            'success',
            'Fotografia atualizada com sucesso!'
        );
    }

    public function destroy(
        Request $request,
        User $user,
        GerenciarFotoUsuario $action
    ) {
        abort_unless(
            $request->user()->is($user)
            || $request->user()->can('update', $user),
            403
        );

        $action->remover($user);

        return back()->with(
            'success',
            'Fotografia removida com sucesso!'
        );
    }
}