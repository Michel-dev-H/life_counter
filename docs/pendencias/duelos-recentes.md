# Duelos Recentes

**Rota:** `/duels` · **Componente:** `App\NativeComponents\RecentDuels` · **View:** `resources/views/native/recent-duels.blade.php`
**Layout:** `App\Layouts\StackLayout` (grupo `nativeGroup`)
**Design Stitch:** **nenhum**
**Tarefas antigas absorvidas:** 020, 021, 030
**Cobertura atual:** `tests/Feature/RecentDuelsTest.php`, `tests/Feature/NativeListLayoutTest.php` (guarda de layout)
**Status geral:** Implementado — não validado além da abertura da tela

## 1. Contexto e requisito

Lista os duelos mais recentes para retomada rápida (030), substituindo a query morta que existia no `HomeDashboard` do legado (D11). Deve servir de porta de entrada para retomar ou limpar partidas (020/021).

## 2. Estado atual

- Consulta: 5 duelos mais recentes, com jogadores ordenados por assento (`app/NativeComponents/RecentDuels.php:19-24`).
- View: estado vazio com texto próprio e, com itens, `<native:list class="w-full flex-1">` dentro de `column h-full` (`resources/views/native/recent-duels.blade.php`).
- Cada linha mostra "Duelo #id", "nome vs nome" e a data de início em `overline` ("Iniciado em dd/mm/aaaa hh:mm"), com chevron `>` ao final e `@navigate="/duel/{id}"`.
- A lista exibe a dica "Deslize para excluir"; o swipe revela a ação destrutiva "Excluir" (`trailing-actions` no `list-item`), que abre um modal de confirmação (`confirmingDeleteId`).
- Confirmar remove o duelo; a cascata vem das FKs `cascadeOnDelete` (`duel_players`, `dice_rolls`, `coin_flips`, `reminders` e, via `duel_player_id`, `life_point_events`). Cancelar apenas limpa o alvo do modal.
- Data exibida por `App\DeviceClock` no fuso do aparelho, com fallback para `config('app.timezone')` (G-7); o `created_at` continua gravado em UTC. Não há rótulo de estado porque, por D30, a lista só contém duelos em andamento.

## 3. Pendências

| ID | Pendência | Origem | Critério de aceite | Status |
|---|---|---|---|---|
| DR-1 | Retomar duelo pela lista | 020 | Tocar na linha abre a arena com PV/turno/fase restaurados | Implementado — não validado |
| DR-2 | Excluir duelo do histórico com exclusão em cascata | 021; D30; informado pelo usuário em 2026-11-24 | Cada linha mantém um ícone fixo ao final (chevron `>`) e a lista exibe a dica "Deslize para excluir"; o swipe revela "Excluir", que abre modal de confirmação; confirmar apaga o duelo e todos os registros ligados — jogadores do duelo, eventos de PV, dados, moedas e lembretes — sem afetar outro duelo; cancelar não apaga nada | Implementado — parcialmente validado (swipe, modal e cancelar ok; confirmação destrutiva não exercitada) |
| DR-3 | Limite fixo de 5 sem "ver mais" | observado 2026-11-17 | Definir: manter 5, paginar ou aumentar o limite com rolagem | Pendente |
| DR-4 | Linha sem data nem estado | 030; D30 | Mostrar a data de início; como não há arquivamento (D30), a lista contém apenas duelos em andamento | Validado no aparelho (2026-11-26) |
| DR-5 | Sem design de referência | observado 2026-11-17 | Decidir com o usuário o desenho da lista antes de acrescentar informação | Pendente |

## 4. Validação no aparelho

1. Sem duelos → mensagem "Nenhum duelo ainda".
2. Com 1 duelo → linha aparece com nomes na ordem dos assentos.
3. Com 6+ duelos → aparece o mais recente; confirmar o limite de 5 (DR-3).
4. Tocar na linha → abre a arena correta (DR-1); voltar retorna à lista.
5. Iniciar um duelo novo e voltar → ele aparece no topo.
6. Lista longa → rola sem derrubar o app (regressão do crash de altura infinita já corrigida em 2026-11-17).
7. Deslizar uma linha → aparece "Excluir"; tocar abre o modal; confirmar remove o duelo da lista e não deixa registros órfãos no banco; cancelar mantém tudo (DR-2).
8. Cada linha mostra "Iniciado em dd/mm/aaaa hh:mm" correspondente à criação do duelo (DR-4).

## 5. Regras aplicáveis

- `.ai/rules/scope.md` — sempre.
- `.ai/rules/app.md` — consulta/ordenação no componente; view não decide.
- `.ai/rules/tests.md` — cenário novo de retomada/exclusão exige teste.
- `.ai/rules/nativephp-docs.md` — **regra de lista**: `native:list` nunca dentro de `native:scroll-view`.

Decisões: D11, D17, D27, D28, D30. Ver `docs/nativephp-refactor/decisions.md`.

## 6. Skills

- `laravel-best-practices` — Eloquent e escopo de consulta.
- `testing-best-practices` — factories de duelo/jogadores.
- `nativephp-mobile-ui` (vendor) — `list`, `list-item`, swipe actions.
- `tailwindcss-development` — classes utilitárias da view.

## 7. Arquivos a inspecionar antes de editar

- `app/NativeComponents/RecentDuels.php`
- `resources/views/native/recent-duels.blade.php`
- `app/Models/Duel.php` (relação `duelPlayers`, estados)
- `tests/Feature/RecentDuelsTest.php`, `tests/Feature/NativeListLayoutTest.php`
- `docs/tarefas/020-…`, `docs/tarefas/021-…`

## 8. Registro de execução

| Data | Agente | O que mudou | Comandos | Resultado |
|---|---|---|---|---|
| 2026-11-17 | auditoria | Arquivo criado a partir do código atual e das tarefas 020/021/030 | leitura de código | 5 pendências abertas |
| 2026-11-17 | correção | `native:list` retirado de dentro do `scroll-view` (crash de altura infinita no Compose) | `php artisan test --compact tests/Feature/NativeListLayoutTest.php` | verde; precisa novo build para validar no device |
| 2026-11-24 | registro | DR-2 consolidada (swipe + dica "Deslize para excluir" + confirmação, cascata) e DR-4 ajustado por D30 (sem arquivamento/estado finalizado) | leitura de código | pendências abertas |
| 2026-11-24 | implementação | DR-2: swipe destrutivo com dica, modal de confirmação e exclusão em cascata via `$duel->delete()`; testes cobrem confirmação, cancelamento, alvo ausente e contagem zero em todas as tabelas relacionadas, com outro duelo intacto | `php artisan test --compact tests/Feature/RecentDuelsTest.php`, `vendor/bin/pint --dirty --format agent`, `php artisan native:validate`, `php artisan test --compact` | 7/7 no arquivo e 174/174 na suíte; validação no device pendente |
| 2026-11-24 | implementação | DR-4: data de início em `overline` (`$duel->created_at->format('d/m/Y H:i')`); modal só é montado quando há alvo de exclusão | `php artisan test --compact tests/Feature/RecentDuelsTest.php`, `vendor/bin/pint --dirty --format agent`, `php artisan native:validate`, `php artisan test --compact` | 8/8 no arquivo e 175/175 na suíte; validação no device pendente |
| 2026-11-25 | implementação | G-7 nesta tela: data de início passa a ser formatada por `App\DeviceClock` no fuso do aparelho (fallback UTC) | `php artisan test --compact tests/Feature/DateTimeDisplayTest.php`, `php artisan test --compact` | 3/3 novos e 184/184 na suíte; validação no device pendente |
| 2026-11-26 | device | DR-2/DR-4 validados no `ZF525FLTVF`: dica "Deslize para excluir", swipe revela "Excluir", modal "Excluir duelo #3?" com texto de exclusão permanente; Cancelar mantém o item. Banco do aparelho tem `created_at=2026-11-25 16:27:01` UTC e a tela mostrou "Iniciado em 25/11/2026 13:27" (America/Sao_Paulo, UTC−3). Screenshots `val-dr2-modal.png`, `val-arena.png` | `native:screenshot`, `adb shell uiautomator dump`, `adb shell input swipe/tap`, `adb exec-out run-as ... cat database.sqlite` | DR-2 parcial (confirmação destrutiva não exercitada); DR-4 validado |
