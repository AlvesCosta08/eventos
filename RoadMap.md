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
| **Testes automatizados** | 0 testes | **113 testes / 271 assertivas** | **Blindagem total** |
| **Cobertura de linhas** | Não medida | **95,3%** (exclui `Adtc2MvpCommand`, ver ADR-004) | **Meta de 80% superada** |
| **Análise Estática (Larastan)** | Não configurado | **Nível 5 — Zero erros** | **Qualidade Enterprise** |
| **Lógica de Negócio** | Misturada nos Controllers | Isolada em Actions, Scopes e Policies | **SRP Aplicado** |
| **Contratos de Autorização** | Duplicados (Request + Policy) | **Single Source of Truth** | **RN-001 unificada** |
| **DTOs** | Arrays associativos soltos | Evento, User e Agenda tipados | **Type Safety** |
| **UX de Erros 403** | Tela genérica do Laravel | **Tela padronizada + mensagem contextual** | **Feedback acionável** |

---

## 📜 3. Regras de Negócio

| Código | Regra | Onde vive |
| :--- | :--- | :--- |
| **RN-001** | Líder só gerencia eventos de um ano se a agenda do ano estiver liberada para sua congregação (`Bloqueada`, `SomenteSede`, `Liberada`). Admin Geral sempre pode. | `EventoPolicy` → `ControleAgendaService::autorizarGerenciamento()` |
| **RN-002** | Em novembro e dezembro, líderes podem antecipar o cadastro do **ano seguinte**, independentemente do modo configurado. | `ControleAgendaService::isPeriodoAntecipacao()` |
| **RN-003** | A **exclusão** de eventos é exclusiva do Administrador Geral. Líderes apenas criam e editam (sujeitos à RN-001). | `EventoPolicy::delete()` |
| **RN-004** | Apenas um evento do tipo **Campo** é permitido por data. | `StoreEventoRequest::rules()` |

---

## ✅ 4. Marcos Concluídos (Implementado)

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
  - `CreateUserAction`, `UpdateUserAction`, `DeleteUserAction`
  - `GetCongregacoesDisponiveisParaUsuarioAction`
  - `GetDashboardDataAction`
- [x] **FormRequests Aplicados:** Validação movida para `StoreEventoRequest`, `UpdateEventoRequest`, `StoreUserRequest`, `UpdateUserRequest`, `IndexControleAgendaRequest`, `UpdateControleAgendaRequest`.
- [x] **Eloquent Local Scopes Criados no Model `Evento`:**
  - `scopeVisivelPara(User $user)`: Isola a regra de quem vê o quê.
  - `scopeDoMes(CarbonInterface $mes)`: Filtra eventos por mês.
  - `scopeFuturos()`, `scopeProximos($dias)`, `scopeDaCongregacao()` e `scopeFilter()`.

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

### 📦 Fase 8: Consolidação de DTOs
- [x] `CreateUserDTO` e `UpdateUserDTO` (`App\Domain\Users\DTOs`) em uso no `UserController`.
- [x] `AlterarModoAgendaDTO` (`App\Domain\Agenda\DTOs`) criado, com 2 testes unitários (conversão de tipos e rejeição de modo inválido).

### 📈 Fase 9: Cobertura de Testes (de 65,3% para 95,3%)
Medição com PCOV e escrita de testes nas áreas descobertas.
- [x] `ControleAgendaServiceTest` (17 testes): `ControleAgendaService` de 37,1% para **100%**.
- [x] `EventoCrudCompletoTest` (14 testes): `create`, `edit`, `destroy`, `DeleteEventoAction`, `EventoPolicy::view` e `AuditController`.
- [x] `CoberturaComplementarTest` (15 testes): `UserController` (`create`/`edit`), `UserResolver`, `TipoEvento`, Models de agenda, `Congregacao`, scopes do `Evento` e branch de produção do `AppServiceProvider`.
- [x] `UserPolicyTest` (2 testes): `UserPolicy::view` e proteção contra autoexclusão.
- [x] **Bug real encontrado pelos testes:** em `ControleAgendaService::alterarModo()`, a comparação `(string) $modoAnterior === $novoModo->value` lançava erro (enum não converte para string), quebrando a alteração de modo de qualquer ano já cadastrado. Corrigido para `$modoAnterior === $novoModo`. O `ControleAgendaControllerTest` não detectou porque mockava o Service.
- [x] **Teste instável corrigido:** a edição por líder dependia do ano sorteado pela factory (e da janela nov/dez). Os testes agora usam datas fixas e liberam o ano explicitamente.
- [x] **Mock removido:** o teste de `visivelPara` passou a usar um usuário real (Visualizador) em vez de partial mock, eliminando erros de PHPStan.

---

## 🚧 5. Próximos Passos (Backlog / A Fazer)

### 🔹 Alta Prioridade
- [ ] **Testes do `StoreEventoRequest`:** cobrir a RN-004 (um evento de Campo por dia), visualizador bloqueado e data inválida/ausente (linhas hoje descobertas).
- [ ] **Revisar regra do Visualizador:** hoje, Visualizador **com congregação** vê os eventos de **todas** as congregações, enquanto sem congregação não vê nenhum (`Evento::scopeVisivelPara`). Confirmar com o responsável pelo requisito se é intencional.
- [ ] **Aposentar o `Adtc2MvpCommand`:** é um gerador de scaffolding com heredocs que contém credenciais demo na view de login e testes legados. Rodá-lo novamente pode sobrescrever arquivos evoluídos. Remover ou mover para `docs/`, e confirmar que as credenciais demo não existem em produção.

### 🔹 Média Prioridade (Robustez e DX)
- [ ] **API Resources:** Criar `EventoResource` e `UserResource` para padronizar serialização JSON (preparação para SPA/Vue/React).
- [ ] **Domain Events:** Implementar eventos de domínio (ex: `EventoCriado`, `ModoAgendaAlterado`) para desacoplar efeitos colaterais (e-mails, logs de auditoria).
- [ ] **Contracts (Interfaces):** Criar `ControleAgendaServiceInterface` para facilitar mocking avançado e inversão de dependência.
- [ ] **Refatoração do `EventoPolicy::create()`:** Avaliar se o método `create()` (sem ano) pode ser fundido com `createForYear()` via optional parameter.
- [ ] **Enum em vez de string:** trocar `'campo'` por `TipoEvento::Campo->value` no `StoreEventoRequest`.
- [ ] **Teste sem mock no Controller de agenda:** adicionar ao `ControleAgendaControllerTest` um caso que não mocke o Service e confirme a gravação do modo no banco.

### 🔹 Baixa Prioridade (Infraestrutura e DevOps)
- [ ] **CI/CD Pipeline:** Configurar GitHub Actions ou GitLab CI para rodar `pest` + `phpstan` automaticamente em cada Pull Request (incluindo `pest --coverage --min=80`).
- [ ] **Refatoração do Seeder:** Tornar o `EventoSeeder` idempotente (usando `updateOrCreate` ou verificando existência) para evitar duplicação em `db:seed`.
- [ ] **Baseline do PHPStan:** Gerar `phpstan-baseline.neon` para congelar erros conhecidos e bloquear apenas regressões futuras (útil quando o projeto escalar).
- [ ] **Lacunas menores de cobertura:** DTOs de Evento (ramos com enum já instanciado), `UpdateUserRequest`, `StoreUserRequest`, `SessaoDiagnostico`, `User`, `CalendarioPublicoController`.

---

## 🛠️ 6. Comandos Úteis de Manutenção

```bash
# Rodar toda a suíte de testes
./vendor/bin/pest

# Rodar testes em paralelo (mais rápido)
./vendor/bin/pest --parallel

# Rodar testes com cobertura (requer PCOV ou Xdebug)
./vendor/bin/pest --coverage

# Exigir cobertura mínima (falha se ficar abaixo)
./vendor/bin/pest --coverage --min=80

# Relatório de cobertura em HTML
./vendor/bin/pest --coverage-html=coverage-report

# Rodar análise estática (garantir que continua 100% limpo)
./vendor/bin/phpstan analyse --memory-limit=1G

# Formatar código automaticamente (Laravel Pint)
./vendor/bin/pint

# Verificar rotas registradas
php artisan route:list

# Limpar caches do Laravel (útil após refatorações)
php artisan optimize:clear

# Detectar testes instáveis (rodar a suíte várias vezes)
for i in 1 2 3 4 5; do ./vendor/bin/pest --compact | tail -3; done
```

---

## 🏆 7. Princípios de Engenharia Aplicados

| Princípio | Aplicação no Projeto |
| :--- | :--- |
| ✅ **TDD** | Testes guiam a refatoração; 113 testes verdes como rede de segurança |
| ✅ **SRP** | Cada classe faz uma coisa (Controller delega, Action executa, Policy autoriza) |
| ✅ **DRY** | Lógica duplicada extraída para Scopes, Actions e Service único |
| ✅ **Imutabilidade** | `readonly` properties nos DTOs; constantes para meses de antecipação |
| ✅ **Type Safety** | Enums (`UserRole`, `ModoAgenda`, `SituacaoEvento`, `TipoEvento`) + PHPDoc + Larastan nível 5 |
| ✅ **Clean Architecture** | Separação clara: HTTP → Application (Actions/DTOs) → Domain (Models/Policies) |
| ✅ **Single Source of Truth** | RN-001 centralizada na Policy; RN-002 em método nomeado do Service |
| ✅ **Fail Fast** | `autorizarGerenciamento()` lança exceção contextual em vez de retornar bool |
| ✅ **Testes que revelam defeitos** | A cobertura expôs um bug real em `alterarModo()` que testes com mock escondiam |

---

## 📚 8. Decisões Arquiteturais Registradas (ADRs)

### ADR-001: Por que a antecipação nov/dez é override temporal e não estado?
- **Decisão:** A RN-002 foi implementada como override de autorização em `podeGerenciar()`, sem alterar o modo gravado no banco.
- **Razão:** Preservar a trilha de auditoria (`HistoricoControleAgenda`) e permitir que o Admin configure o modo real para janeiro em diante.
- **Consequência:** A tela do Admin mostra o modo configurado + badge "Antecipação ativa" — dois estados visuais distintos.

### ADR-002: Por que unificar RN-001 na Policy em vez de manter no Request?
- **Decisão:** `StoreEventoRequest` e `UpdateEventoRequest` agora delegam ao Gate (`EventoPolicy`), que chama `ControleAgendaService::autorizarGerenciamento()`.
- **Razão:** Eliminar duplicidade de contratos (era `podeGerenciar` no Request e `autorizarGerenciamento` na Policy).
- **Consequência:** Um único ponto de falha; testes mais simples; consistente com o padrão Laravel.

### ADR-003: Por que ignorar erros do Pest no `phpstan.neon` em vez de corrigir?
- **Decisão:** `ignoreErrors` direcionados por path: `tests`.
- **Razão:** O Pest injeta métodos via traits/magic que o Larastan não enxerga; corrigir exigiria `@property` em todos os Models ou abandonar o Pest.
- **Consequência:** Restrição de path preserva o sinal de erro na produção (`app/`).

### ADR-004: Por que excluir o `Adtc2MvpCommand` da medição de cobertura?
- **Decisão:** Arquivo excluído do bloco `<source>` do `phpunit.xml`.
- **Razão:** É um gerador de scaffolding (seed, views, config do Pest e testes legados em heredocs), sem regra de negócio. Testá-lo só validaria strings, e suas milhares de linhas distorciam o percentual.
- **Consequência:** A cobertura passou a refletir o código de aplicação (95,3%). O comando contém credenciais demo e testes legados que podem divergir dos atuais; a recomendação é aposená-lo (ver Backlog).

### ADR-005: Por que a exclusão de eventos é exclusiva do Admin Geral (RN-003)?
- **Decisão:** `EventoPolicy::delete()` retorna verdadeiro apenas para o Administrador Geral.
- **Razão:** Evitar perda de dados da agenda por líderes; a trilha de auditoria registra as exclusões feitas pelo Admin.
- **Consequência:** Líderes recebem 403 ao tentar excluir, mesmo eventos da própria congregação. Os testes `EventoCrudCompletoTest` documentam esse comportamento.

---

## 💡 Como usar este arquivo

1. Mantenha este arquivo na raiz do projeto (`~/Projetos/eventos/RoadMap.md`).
2. Atualize a seção **Métricas** ao final de cada sprint.
3. Marque itens do Backlog como `[x]` conforme forem implementados.
4. Use os **ADRs** para onboarding de novos desenvolvedores — explicam o "porquê" das decisões.
5. Revise o Backlog a cada trimestre para reordenar prioridades.