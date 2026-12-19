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

class UpdateEventoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $evento = $this->route('evento');

        if (! $user || ! $evento) {
            return false;
        }

        Gate::authorize('update', $evento);

        $data = $this->input('dt_evento');

        if (is_string($data)) {
            try {
                $dataEvento = Carbon::createFromFormat('!Y-m-d', $data);

                if (
                    $dataEvento !== null
                    && $dataEvento->format('Y-m-d') === $data
                ) {
                    $novoAno = (int) $dataEvento->year;
                    $anoOriginal = (int) $evento->dt_evento->year;

                    if ($novoAno !== $anoOriginal) {
                        $congregacaoId = $user->isLiderCongregacao()
                            ? (int) $user->congregacao_id
                            : (int) (
                                $this->input('congregacao_id')
                                ?? $evento->congregacao_id
                            );

                        Gate::authorize(
                            'createForYear',
                            [Evento::class, $novoAno, $congregacaoId]
                        );
                    }
                }
            } catch (\Throwable $e) {
                // Data inválida: será tratada pelas regras de validação.
            }
        }

        return true;
    }

    public function rules(): array
    {
        $eventoId = $this->route('evento')?->id;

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
                ) use ($eventoId) {
                    if ($this->input('tipo') === 'campo') {
                        $query = Evento::whereDate('dt_evento', $value)
                            ->where('tipo', 'campo');

                        if ($eventoId) {
                            $query->where('id', '!=', $eventoId);
                        }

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

            'remover_video' => [
                'sometimes',
                'boolean',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'video.uploaded' => 'Não foi possível receber o vídeo. Escolha um arquivo de até 5 MB e tente novamente.',

            'video.file' => 'O arquivo enviado não é um vídeo válido.',

            'video.mimetypes' => 'Formato não permitido. Envie um vídeo MP4, WebM ou MOV.',

            'video.mimes' => 'Formato não permitido. Envie um vídeo MP4, WebM ou MOV.',

            'video.max' => 'O vídeo ultrapassa o limite permitido de 5 MB. Reduza o tamanho do arquivo e tente novamente.',

            'remover_video.boolean' => 'O campo remover vídeo é inválido.',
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