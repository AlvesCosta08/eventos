# 🗺️ RoadMap de Evolução Arquitetural - ADTC2 Eventos

**Projeto:** ADTC2 Eventos (Laravel 12 + MySQL 8.0)  
**Data de Atualização:** 28 de Novembro de 2026  
**Responsável:** Engenharia de Software (Refatoração Guiada por TDD + Análise Estática)

---

## 📌 1. Visão Geral

Este documento registra a transformação arquitetural do sistema ADTC2 Eventos. O objetivo foi migrar de uma base de código com lógica acoplada e sem testes para uma arquitetura limpa, testável, tipada e seguindo os princípios SOLID e Clean Architecture, utilizando **TDD (Test-Driven Development)** e **Análise Estática (Larastan)**.

---

## 📊 2. Métricas de Transformação (Antes vs. Depois)

| Métrica | Estado Inicial | Estado Atual | Impacto |
| :--- | :--- | :--- | :--- |
| **Linhas no `EventoController`** | 244 linhas | ~95 linhas | **-61%** (Código enxuto) |
| **Linhas no `DashboardController`** | 50 linhas | ~10 linhas | **-80%** (Delegação total) |
| **Cobertura de Testes (Feature)** | 0 testes | **63 testes / 170 assertivas** | **Blindagem total** |
| **Análise Estática (Larastan)** | Não configurado | **Nível 5 — Zero erros** | **Qualidade Enterprise** |
| **Lógica de Negócio** | Misturada nos Controllers | Isolada em Actions, Scopes e Policies | **SRP Aplicado** |
| **Contratos de Autorização** | Duplicados (Request + Policy) | **Single Source of Truth** | **RN-001 unificada** |
| **UX de Erros 403** | Tela genérica do Laravel | **Tela padronizada + mensagem contextual** | **Feedback acionável** |

---

## ✅ 3. Marcos Concluídos (Implementado)

### 🧪 Fase 1: Rede de Segurança (TDD)
Criação de testes de caracterização *antes* de qualquer refatoração, garantindo que o comportamento existente fosse preservado.
- [x] `EventoControllerTest.php` (5 testes: criação, edição, isolamento de congregação, dados maliciosos).
- [x] `EventoTest.php` (4 testes: transferência entre congregações, visualização restrita).
- [x] `ControleAgendaControllerTest.php` (4 testes: autorização, atualização de modo).
- [x] `UserControllerTest.php` (5 testes: CRUD completo e isolamento de perfil).
- [x] `CalendarioPublicoControllerTest.php` (4 testes: filtros de mês, acesso público).
- [x] `DashboardControllerTest.php` (3 testes: agregação de dados por perfil).
- [x] `DashboardTest.php` (2 testes: próximos eventos e isolamento do líder).
- [x] `AuthTest.php` (6 testes: login, logout, rate limiting).
- [x] `AuditoriaEventoTest.php` + `AuditoriaViaHttpTest.php` (5 testes: trilha de auditoria).
- [x] `Producao/CsrfRealTest.php` (3 testes: CSRF em cenário real).
- [x] `SubdiretorioUrlTest.php` (2 testes: APP_URL com subdiretório).
- [x] `SessaoDiagnosticoTest.php` (10 testes: diagnóstico de sessão/cookies).
- [x] `AntecipacaoAgendaTest.php` (6 testes: **RN-002 blindada**).

### 🏗️ Fase 2: Refatoração de Controllers (SRP & DRY)
Remoção de lógica de negócio dos controllers, delegando para camadas inferiores.
- [x] **Actions Criadas:**
  - `CreateEventoAction`, `UpdateEventoAction`, `DeleteEventoAction`
  - `GetCongregacoesDisponiveisParaUsuarioAction`
  - `GetDashboardDataAction`
- [x] **FormRequests Aplicados:** Validação movida para `StoreEventoRequest`, `UpdateEventoRequest`, `IndexControleAgendaRequest`, etc.
- [x] **Eloquent Local Scopes Criados no Model `Evento`:**
  - `scopeVisivelPara(User $user)`: Isola a regra de quem vê o quê.
  - `scopeDoMes(CarbonInterface $mes)`: Filtra eventos por mês.
  - `scopeFuturos()` e `scopeProximos($dias)`.

### 🔍 Fase 3: Análise Estática Rigorosa (Larastan)
Configuração e limpeza total do código para garantir segurança de tipos.
- [x] Instalação e configuração do `larastan/larastan` (Nível 5).
- [x] Correção de inferência de tipos com PHPDoc (`@property-read \Carbon\Carbon $dt_evento`, `@property-read UserRole $role`).
- [x] Correção de comparações estritas (`=== null` em vez de `=== false` para Carbon).
- [x] Eliminação de operadores nullsafe redundantes (`?->`).
- [x] Correção do `UserResolver` (retornava ID em vez de `Authenticatable`).
- [x] Tipagem explícita em `UserFactory::lider()`.
- [x] Remoção de `in_array()` redundante no `EventoSeeder`.
- [x] **Resultado:** `[OK] No errors` em `app/`, `database/`, `tests/` e `routes/`.

### 📦 Fase 4: Introdução de DTOs (Data Transfer Objects)
Substituição de arrays associativos soltos por objetos imutáveis e tipados.
- [x] Criação de `CreateEventoDTO` com factory method `fromArray()`.
- [x] Criação de `UpdateEventoDTO` com factory method `fromArray()`.
- [x] Refatoração das Actions (`CreateEventoAction`, `UpdateEventoAction`) para receber DTOs.
- [x] Atualização do `EventoController` para instanciar DTOs a partir dos Requests.

### 🔐 Fase 5: Unificação da RN-001 (Single Source of Truth)
Centralização da regra de controle da agenda anual em um único contrato.
- [x] **`EventoPolicy`** com métodos `createForYear()` e `update()` delegando ao `ControleAgendaService`.
- [x] **`StoreEventoRequest::authorize()`** reduzido a camada fina (parse do ano + Gate).
- [x] **`UpdateEventoRequest::authorize()`** validando ano original E ano de destino (quando data muda).
- [x] Injeção do Service via construtor na Policy (sem `app()` espalhado).
- [x] Mocks dos testes alinhados ao novo contrato (`autorizarGerenciamento`).

### ⏰ Fase 6: RN-002 — Antecipação Automática (Nov/Dez)
Implementação da regra temporal para planejamento antecipado.
- [x] Método `isPeriodoAntecipacao()` no `ControleAgendaService` (constante `MESES_ANTECIPACAO = [11, 12]`).
- [x] Override temporal em `podeGerenciar()` sem alterar estado gravado (auditoria preservada).
- [x] Banner + badge na view `controle-agenda.index` informando o Admin.
- [x] 6 testes Pest blindando a janela temporal (incluindo expiração em janeiro).

### 🎨 Fase 7: UX de Erros Padronizada
- [x] Tela `errors/403.blade.php` customizada com mensagem dinâmica (`$exception->getMessage()`).
- [x] Orientação contextual para líderes ("solicite ao Administrador Geral").
- [x] Botões de ação com estilos inline (compatível com Tailwind v4 + Vite).

---

## 🚧 4. Próximos Passos (Backlog / A Fazer)

### 🔹 Alta Prioridade (Consolidação DTO)
- [ ] **DTOs no `UserController`**: Criar `CreateUserDTO` e `UpdateUserDTO` para eliminar arrays associativos.
- [ ] **DTOs no `ControleAgendaController`**: Criar `AlterarModoAgendaDTO` para encapsular `(ano, novoModo)`.

### 🔹 Média Prioridade (Robustez e DX)
- [ ] **API Resources:** Criar `EventoResource` e `UserResource` para padronizar serialização JSON (preparação para SPA/Vue/React).
- [ ] **Domain Events:** Implementar eventos de domínio (ex: `EventoCriado`, `ModoAgendaAlterado`) para desacoplar efeitos colaterais (e-mails, logs de auditoria).
- [ ] **Contracts (Interfaces):** Criar `ControleAgendaServiceInterface` para facilitar mocking avançado e inversão de dependência.
- [ ] **Refatoração do `EventoPolicy::create()`:** Avaliar se o método `create()` (sem ano) pode ser fundido com `createForYear()` via optional parameter.

### 🔹 Baixa Prioridade (Infraestrutura e DevOps)
- [ ] **CI/CD Pipeline:** Configurar GitHub Actions ou GitLab CI para rodar `pest` + `phpstan` automaticamente em cada Pull Request.
- [ ] **Cobertura de Testes (Coverage):** Configurar Xdebug/PCOV e buscar >80% de cobertura de linhas (`./vendor/bin/pest --coverage --min=80`).
- [ ] **Refatoração do Seeder:** Tornar o `EventoSeeder` idempotente (usando `updateOrCreate` ou verificando existência) para evitar duplicação em `db:seed`.
- [ ] **Baseline do PHPStan:** Gerar `phpstan-baseline.neon` para congelar erros conhecidos e bloquear apenas regressões futuras (útil quando o projeto escalar).

---

## 🛠️ 5. Comandos Úteis de Manutenção

```bash
# Rodar toda a suíte de testes
./vendor/bin/pest

# Rodar testes em paralelo (mais rápido)
./vendor/bin/pest --parallel

# Rodar testes com cobertura (requer Xdebug/PCOV)
./vendor/bin/pest --coverage

# Rodar análise estática (garantir que continua 100% limpo)
./vendor/bin/phpstan analyse --memory-limit=1G

# Formatar código automaticamente (Laravel Pint)
./vendor/bin/pint

# Verificar rotas registradas
php artisan route:list

# Limpar caches do Laravel (útil após refatorações)
php artisan optimize:clear


🏆 6. Princípios de Engenharia Aplicados
Princípio
Aplicação no Projeto
✅ TDD
Testes guiam a refatoração; 63 testes verdes como rede de segurança
✅ SRP
Cada classe faz uma coisa (Controller delega, Action executa, Policy autoriza)
✅ DRY
Lógica duplicada extraída para Scopes, Actions e Service único
✅ Imutabilidade
readonly properties nos DTOs; constantes para meses de antecipação
✅ Type Safety
Enums (UserRole, ModoAgenda, SituacaoEvento) + PHPDoc + Larastan nível 5
✅ Clean Architecture
Separação clara: HTTP → Application (Actions/DTOs) → Domain (Models/Policies)
✅ Single Source of Truth
RN-001 centralizada na Policy; RN-002 em método nomeado do Service
✅ Fail Fast
autorizarGerenciamento() lança exceção contextual em vez de retornar bool
📚 7. Decisões Arquiteturais Registradas (ADRs)
ADR-001: Por que a antecipação nov/dez é override temporal e não estado?
Decisão: A RN-002 foi implementada como override de autorização em podeGerenciar(), sem alterar o modo gravado no banco.
Razão: Preservar a trilha de auditoria (HistoricoControleAgenda) e permitir que o Admin configure o modo real para janeiro em diante.
Consequência: A tela do Admin mostra o modo configurado + badge "Antecipação ativa" — dois estados visuais distintos.
ADR-002: Por que unificar RN-001 na Policy em vez de manter no Request?
Decisão: StoreEventoRequest e UpdateEventoRequest agora delegam ao Gate (EventoPolicy), que chama ControleAgendaService::autorizarGerenciamento().
Razão: Eliminar duplicidade de contratos (era podeGerenciar no Request e autorizarGerenciamento na Policy).
Consequência: Um único ponto de falha; testes mais simples; consistente com o padrão Laravel.
ADR-003: Por que ignorar erros do Pest no phpstan.neon em vez de corrigir?
Decisão: ignoreErrors direcionados por path: tests.
Razão: O Pest injeta métodos via traits/magic que o Larastan não enxerga; corrigir exigiria @property em todos os Models ou abandonar o Pest.
Consequência: Restrição de path preserva o sinal de erro na produção (app/).
💡 Como usar este arquivo
Mantenha este arquivo na raiz do projeto (~/Projetos/eventos/RoadMap.md).
Atualize a seção Métricas ao final de cada sprint.
Marque itens do Backlog como [x] conforme forem implementados.
Use os ADRs para onboarding de novos desenvolvedores — explicam o "porquê" das decisões.
Revise o Backlog a cada trimestre para reordenar prioridades.


Basta copiar tudo o que está dentro do bloco acima e salvar como `RoadMap.md`. Com isso, seu projeto tem não apenas um código de qualidade *enterprise*, mas também a documentação viva que sustenta essa qualidade. 

Quando quiser atacar a próxima sprint (DTOs no `UserController` + CI/CD), é só me chamar. 💪🔥