<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\User;

class FotoUsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        $usuario = $this->route('user');
        $autenticado = $this->user();

        return $autenticado
            && $usuario instanceof User
            && (
                $autenticado->is($usuario)
                || $autenticado->can('update', $usuario)
            );
    }

    public function rules(): array
    {
        return [
            'foto' => [
                'bail',
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
                'dimensions:max_width=3000,max_height=3000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'foto.required' => 'Selecione uma fotografia.',
            'foto.image' => 'O arquivo precisa ser uma imagem.',
            'foto.mimes' => 'Utilize JPG, PNG ou WebP.',
            'foto.max' => 'A fotografia deve ter até 2 MB.',
            'foto.dimensions' => 'A imagem deve ter até 3000 x 3000 pixels.',
        ];
    }
}