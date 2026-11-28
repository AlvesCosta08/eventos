<?php

namespace App\Policies;

use App\Domain\Agenda\Services\ControleAgendaService;
use App\Models\Evento;
use App\Models\User;

class EventoPolicy
{
    public function __construct(
        private ControleAgendaService $agenda
    ) {}

    /**
     * Permite acessar a listagem de eventos.
     * O controller restringe os registros via scope visivelPara.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Permite visualizar eventos da própria congregação
     * ou todos, no caso do administrador.
     */
    public function view(User $user, Evento $evento): bool
    {
        return $user->isAdminGeral()
            || $user->pertenceACongregacao((int) $evento->congregacao_id);
    }

    /**
     * Autoriza a ABERTURA do formulário de cadastro.
     * Apenas perfil — ainda não há ano escolhido.
     * A RN-001 do ano é verificada em createForYear().
     */
    public function create(User $user): bool
    {
        if ($user->isAdminGeral()) {
            return true;
        }

        return $user->isLiderCongregacao()
            && $user->congregacao_id !== null;
    }

    /**
     * ✅ RN-001 (contrato unificado): autoriza a PERSISTÊNCIA
     * de um novo evento no ano/congregação informados.
     *
     * Delega ao Service, que lança AuthorizationException
     * com mensagem contextual quando bloqueado.
     */
    public function createForYear(User $user, int $ano, int $congregacaoId): bool
    {
        $this->agenda->autorizarGerenciamento($user, $ano, $congregacaoId);

        return true;
    }

    /**
     * ✅ RN-001 (mesmo contrato): autoriza a edição conforme
     * o ano original do evento e a congregação.
     */
    public function update(User $user, Evento $evento): bool
    {
        $this->agenda->autorizarGerenciamento(
            $user,
            (int) $evento->dt_evento->year,
            (int) $evento->congregacao_id
        );

        return true;
    }

    /**
     * Exclusão exclusiva do Administrador Geral.
     */
    public function delete(User $user, Evento $evento): bool
    {
        return $user->isAdminGeral();
    }
}