<?php

namespace App\Http\Requests;

use App\Domain\Eventos\Enums\SituacaoEvento;
use App\Domain\Eventos\Enums\TipoEvento;
use App\Models\Evento;
use Carbon\Carbon;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreEventoRequest extends FormRequest
{
    /**
     * Autorização delegada à EventoPolicy.
     */
    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user || ! $user->podeGerenciarEventos()) {
            return false;
        }

        $data = $this->input('dt_evento');

        // Data ausente ou inválida: o rules() tratará a validação.
        if (! is_string($data)) {
            return true;
        }

        try {
            $dataEvento = Carbon::createFromFormat('!Y-m-d', $data);

            if (
                $dataEvento === null
                || $dataEvento->format('Y-m-d') !== $data
            ) {
                return true;
            }

            $ano = (int) $dataEvento->year;
        } catch (\Throwable $e) {
            return true;
        }

        // Líder: utiliza a própria congregação.
        // Admin: utiliza a congregação informada.
        $congregacaoId = $user->isLiderCongregacao()
            ? (int) $user->congregacao_id
            : (int) $this->input('congregacao_id');

        Gate::authorize(
            'createForYear',
            [Evento::class, $ano, $congregacaoId]
        );

        return true;
    }

    public function rules(): array
    {
        return [
            'evento' => [
                'required',
                'string',
                'max:150',
            ],

            'tipo' => [
                'required',
                Rule::enum(TipoEvento::class),
            ],

            'anotacoes' => [
                'nullable',
                'string',
            ],

            'congregacao_id' => [
                'required',
                'integer',
                Rule::exists('congregacoes', 'id'),
            ],

            'dt_evento' => [
                'required',
                'date',
                'date_format:Y-m-d',

                function (
                    string $attribute,
                    mixed $value,
                    Closure $fail
                ) {
                    if ($this->input('tipo') === 'campo') {
                        $query = Evento::whereDate('dt_evento', $value)
                            ->where('tipo', 'campo');

                        if ($query->exists()) {
                            $fail(
                                'Já existe um evento do tipo "Campo" '
                                . 'agendado para esta data. '
                                . 'Apenas um evento de Campo é permitido por dia.'
                            );
                        }
                    }
                },
            ],

            'situacao' => [
                'required',
                Rule::enum(SituacaoEvento::class),
            ],

            // Vídeo opcional de até 5 MB.
            'video' => [
                'nullable',
                'file',
                'mimetypes:video/mp4,video/webm,video/quicktime',
                'mimes:mp4,webm,mov',
                'max:5120',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'video.uploaded' => 'Não foi possível receber o vídeo. Escolha um arquivo de até 5 MB e tente novamente.',

            'video.file' => 'Envie apenas um arquivo de vídeo por evento.',

            'video.mimetypes' => 'Envie um vídeo MP4, WebM ou MOV.',

            'video.mimes' => 'Envie um vídeo MP4, WebM ou MOV.',

            'video.max' => 'O vídeo deve ter no máximo 5 MB.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $user = $this->user();

        if (! $user || $user->isAdminGeral()) {
            return;
        }

        if (
            $user->isLiderCongregacao()
            && $user->congregacao_id !== null
        ) {
            $this->merge([
                'congregacao_id' => $user->congregacao_id,
            ]);
        }
    }
}