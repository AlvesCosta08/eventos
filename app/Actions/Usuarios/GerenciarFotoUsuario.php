<?php

namespace App\Actions\Usuarios;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class GerenciarFotoUsuario
{
    public function salvar(
        User $usuario,
        UploadedFile $arquivo
    ): void {
        if (
            !extension_loaded('gd')
            || !function_exists('imagewebp')
        ) {
            throw new RuntimeException(
                'O suporte GD/WebP não está disponível.'
            );
        }

        $conteudoOriginal = file_get_contents(
            $arquivo->getRealPath()
        );

        if ($conteudoOriginal === false) {
            throw new RuntimeException(
                'Não foi possível ler a fotografia.'
            );
        }

        $imagem = @imagecreatefromstring($conteudoOriginal);

        if ($imagem === false) {
            throw ValidationException::withMessages([
                'foto' => 'Não foi possível processar a imagem.',
            ]);
        }

        $largura = imagesx($imagem);
        $altura = imagesy($imagem);
        $lado = min($largura, $altura);

        $origemX = intdiv($largura - $lado, 2);
        $origemY = intdiv($altura - $lado, 2);

        $destino = imagecreatetruecolor(256, 256);

        if ($destino === false) {
            throw new RuntimeException(
                'Não foi possível criar a imagem.'
            );
        }

        $fundo = imagecolorallocate(
            $destino,
            255,
            255,
            255
        );

        imagefill($destino, 0, 0, $fundo);

        if (!imagecopyresampled(
            $destino,
            $imagem,
            0,
            0,
            $origemX,
            $origemY,
            256,
            256,
            $lado,
            $lado
        )) {
            throw new RuntimeException(
                'Não foi possível redimensionar a imagem.'
            );
        }

        ob_start();

        try {
            $resultado = imagewebp($destino, null, 80);
            $conteudo = ob_get_contents();
        } finally {
            ob_end_clean();
        }

        if (!$resultado || !$conteudo) {
            throw new RuntimeException(
                'Não foi possível converter a fotografia.'
            );
        }

        $caminho = 'fotos-usuarios/'
            . Str::uuid()
            . '.webp';

        $disk = Storage::disk('local');

        $fotoAnterior = $usuario->foto;

        if (!$disk->put($caminho, $conteudo)) {
            throw new RuntimeException(
                'Não foi possível armazenar a fotografia.'
            );
        }

        try {
            $usuario->foto = $caminho;

            if (!$usuario->save()) {
                throw new RuntimeException(
                    'Não foi possível atualizar o usuário.'
                );
            }
        } catch (Throwable $exception) {
            $disk->delete($caminho);

            throw $exception;
        }

        if ($fotoAnterior) {
            $disk->delete($fotoAnterior);
        }
    }

    public function remover(User $usuario): void
    {
        $fotoAnterior = $usuario->foto;

        $usuario->foto = null;

        if (!$usuario->save()) {
            throw new RuntimeException(
                'Não foi possível remover a fotografia.'
            );
        }

        if ($fotoAnterior) {
            Storage::disk('local')->delete($fotoAnterior);
        }
    }
}