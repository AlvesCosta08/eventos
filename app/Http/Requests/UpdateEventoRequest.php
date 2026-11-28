<?php

namespace App\Http\Requests;

use App\Domain\Agenda\Services\ControleAgendaService;
use App\Domain\Eventos\Enums\SituacaoEvento;
use App\Domain\Eventos\Enums\TipoEvento;
use App\Models\Evento;
use Carbon\Carbon;
use Closure;
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Http\FormRequest;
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

        // ✅ Contrato unificado: ano original + congregação do evento.
        // A Policy delega ao Service (exceção contextual se bloqueado).
        Gate::authorize('update', $evento);

        // ✅ Se a data mudou de ano, o ano de destino também
        // precisa estar liberado — mesmo contrato da criação.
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
                            : (int) ($this->input('congregacao_id') ?? $evento->congregacao_id);

                        Gate::authorize('createForYear', [Evento::class, $novoAno, $congregacaoId]);
                    }
                }
            } catch (\Throwable $e) {
                // Data inválida: o rules() tratará com erro de validação.
            }
        }

        return true;
    }

    public function rules(): array
    {
        // ✅ Captura o ID do evento para ignorá-lo na validação de unicidade
        $eventoId = $this->route('evento')?->id;

        return [
            'evento' => ['required', 'string', 'max:150'],
            'tipo' => ['required', Rule::enum(TipoEvento::class)], // ✅ Novo campo
            'anotacoes' => ['nullable', 'string'],
            'congregacao_id' => ['required', 'integer', Rule::exists('congregacoes', 'id')],
            'dt_evento' => [
                'required',
                'date',
                'date_format:Y-m-d',
                // ✅ Regra de Negócio: Apenas um evento do tipo "Campo" por dia (ignorando o próprio evento em edição)
                function (string $attribute, mixed $value, Closure $fail) use ($eventoId) {
                    if ($this->input('tipo') === 'campo') {
                        $query = Evento::whereDate('dt_evento', $value)
                            ->where('tipo', 'campo');

                        if ($eventoId) {
                            $query->where('id', '!=', $eventoId);
                        }

                        if ($query->exists()) {
                            $fail('Já existe um evento do tipo "Campo" agendado para esta data. Apenas um evento de Campo é permitido por dia.');
                        }
                    }
                },
            ],
            'situacao' => ['required', Rule::enum(SituacaoEvento::class)],
        ];
    }

    protected function prepareForValidation(): void
    {
        $user = $this->user();

        if (! $user || $user->isAdminGeral()) {
            return;
        }

        if ($user->isLiderCongregacao() && $user->congregacao_id !== null) {
            $this->merge([
                'congregacao_id' => $user->congregacao_id,
            ]);
        }
    }
}