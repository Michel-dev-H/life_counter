# Arena

**Rota:** `/duel/{duel}` · **Componente:** `App\NativeComponents\DuelArena` · **View:** `resources/views/native/duel-arena.blade.php`
**Layout:** `App\Layouts\StackLayout` (top bar com voltar)
**Design Stitch:** `docs/design/arena.html` (2 jogadores) e `docs/design/multi_duelists.html` (multi)
**Tarefas antigas absorvidas:** 007, 008, 009, 010, 011, 014, 018, 019, 020, 021, 028, 029
**Cobertura atual:** `tests/Feature/DuelArenaScreenTest.php`, `tests/Feature/DuelTurnDomainTest.php`, `tests/Feature/LifePointsTest.php`, `tests/Feature/DuelToolsDomainTest.php`
**Status geral:** Implementado — parcialmente validado no aparelho (navegação e render)

## 1. Contexto e requisito

Tela central: pontos de vida por jogador com controles rápidos, calculadora, undo/redo, fases/turno/rodada, cronômetro, sorteio de primeiro jogador, reordenação e edição de identidade, além do acesso às ferramentas (dados, moeda, lembretes).

## 2. Estado atual

- PV e regras no domínio: `DuelPlayer::addLifePoints/subtractLifePoints/halveLifePoints/doubleLifePoints/setLifePointsTo/restoreStartingLifePoints`; a tela só orquestra (`DuelArena::changeLifePoints`, `:496-517`).
- Controles rápidos `−1000 / −500 / +500 / +1000`, `÷2`, `×2`, `Calc`, `Rest.` (`duel-arena.blade.php:79-120`).
- Calculadora em modal com operações Somar/Subtrair/Definir (`DuelArena.php:181-218`; view `:198-235`).
- Undo/redo por evento, com botões desabilitados quando não há evento (`DuelArena.php:220-242`; view `:34-47`).
- Fases por botão, turno/rodada, cronômetro Iniciar/Pausar/Zerar (`:285-322`; view `:13-48`), com `#[Poll(1000)]` (`:324-328`).
- Sorteio de primeiro jogador em modal (nome sorteado + nota de auxílio + OK), sem persistir; OK limpa o resultado e a arena volta ao normal (`DuelArena.php:306-320`; view `:297-309`).
- Reordenar jogadores grava a ordem em `Setting` (`duel.layout.order.{id}`, `:244-277`, `:488-491`).
- Identidade editável em modal (`:353-394`; view `:238-293`).
- Vibração opt-in gravada em `Setting` (`duel.feedback.haptics`), desligada com mensagem se o device recusar (`:330-351`).
- "Última alteração" com autor e valor (`:405-409`; view `:50-57`).
- Ferramentas navegam para telas empilhadas (`view:150-172`).
- Menu de opções (ícone `⋮`) na faixa de fases: `NavAction` "Finalizar Duelo" (destrutivo) abre um modal que avisa a exclusão permanente de jogadores, PV, dados, moedas e lembretes; confirmar faz `replace('/')` e apaga o duelo em cascata; cancelar mantém tudo.
- Root em `scroll-view` (`view:1-2`), sem `native:list` — a guarda `NativeListLayoutTest` não se aplica.

## 3. Pendências

| ID | Pendência | Origem | Critério de aceite | Status |
|---|---|---|---|---|
| AR-1 | Feedback sonoro de PV | 009 | Som (ou confirmação explícita de que só vibração é aceitável) ao alterar PV; hoje só há `Device::vibrate()` | Pendente |
| AR-2 | Histórico unificado da partida | 019 | Lista/tela com todas as alterações (PV, turno, fase, dados, moeda, lembretes), não só a última | Pendente |
| AR-3 | Arquivamento e retenção de duelos | 021; D30 | **Fora de escopo por D30**: sem arquivamento e sem expurgo automático; retenção = exclusão confirmada (DR-2/AR-11) | Fora de escopo |
| AR-4 | Confirmação ao reabrir duelo | 020 | Reabrir um duelo em andamento pede confirmação e restaura turno/fase/PV corretamente após cold start | Pendente |
| AR-5 | Controles avançados de PV | 008 | Definir se existem presets configuráveis/atalhos; no nativo não há teclado físico, então a decisão precisa ser explícita | Pendente |
| AR-6 | Cronômetro além de play/pause/zerar | 018 | Duração por turno, aviso de tempo esgotado e comportamento ao avançar turno | Pendente |
| AR-7 | Wake lock durante a partida | 028 | Tela não apaga durante um duelo ativo (ou decisão registrada de não usar) | Pendente |
| AR-8 | Layout multi vs. `multi_duelists.html` | 010, 011 | Painéis hoje empilhados verticalmente; comparar com o design (que mostra 2P lado a lado) e decidir a divergência | Pendente |
| AR-9 | Custo do `#[Poll(1000)]` em partida longa | D12 | Medir bateria/CPU em 30 min de partida; hoje o poll roda sempre, mesmo com cronômetro parado | Pendente |
| AR-10 | Sorteio não entra no histórico | 014 | Registrar o resultado do sorteio como evento quando AR-2 existir | Pendente |
| AR-11 | Finalizar Duelo pela Arena | informado pelo usuário em 2026-11-24; D30 | Menu de opções na arena com "Finalizar Duelo"; selecionar abre modal informando que PV, jogadores, dados, moedas e lembretes serão apagados permanentemente; confirmar exclui em cascata e navega para a Home (`/`), sem deixar o duelo excluído alcançável pelo voltar; cancelar mantém tudo | Implementado — parcialmente validado (menu, modal e cancelar ok; confirmação destrutiva não exercitada) |
| AR-12 | Card do sorteio fica fixo na arena | informado pelo usuário em 2026-11-25 | O resultado do sorteio do primeiro jogador não pode permanecer na tela; exibir em modal com o nome sorteado, a nota de auxílio e um botão OK que fecha e limpa o resultado; a arena volta ao estado normal após o OK | Validado no aparelho (2026-11-26) |
| AR-13 | Calculadora sem cara de calculadora | informado pelo usuário em 2026-11-26 | Redesenhar a calculadora da Arena com ambiente de calculadora real: visor mostrando o valor sendo digitado (e o PV atual/prévia do resultado), teclado próprio 0–9 com `C` e apagar (sem abrir o teclado do celular), operações Somar/Subtrair/Definir e presets 500/1.000/2.000/4.000 que substituem o valor; manter os limites de 0 a 999.999 e o botão de ação com o rótulo do modo (Recuperar/Aplicar dano/Definir PV) | Implementado — não validado |
| AR-14 | PV do jogador sem cor no tema escuro | observado 2026-11-26 (device `ZF525FLTVF`) | O número grande de PV não tem classe de cor (`text-theme-on-surface`), ficando quase invisível no card escuro; aplicar cor explícita e validar contraste no aparelho | Implementado — não validado |

**Fora de escopo (decisão registrada):** rotação 180° do painel do oponente (D3) e "expandir painel do jogador" (D20). Contadores de campo não existem (D4). Nenhum dos três deve ser reintroduzido sem nova decisão.

## 4. Validação no aparelho

1. Configurar 2 jogadores → arena com um painel por jogador e PV inicial correto.
2. Aplicar cada controle: `−1000`, `−500`, `+500`, `+1000`, `÷2`, `×2`, `Rest.` → valor e "última alteração" corretos.
3. Calculadora: somar, subtrair, definir; valor 0, valor > 999.999 e campo vazio → mensagens.
4. Undo/redo em sequência → valores voltam e botões desabilitam nos extremos.
5. Fases: tocar cada fase → seleção muda; avançar turno → rodada/turno corretos.
6. Cronômetro: iniciar, pausar, zerar; deixar 5 min rodando → número acompanha sem travar.
7. Sorteio → modal com o nome sorteado e a nota de auxílio; OK fecha e o card não fica na arena; repetir → pode mudar.
8. Reordenar jogadores (3+ participantes) → ordem persiste após sair e voltar.
9. Editar identidade (nome/cor/ícone) → painel atualiza e histórico antigo não muda.
10. Vibração: ativar → vibra; desativar; device que recusa → mensagem e preferência volta a 0.
11. Dados/Moeda/Lembretes → abre a tela empilhada do duelo correto; voltar retorna à arena.
12. Fechar e reabrir o app → duelo e estado preservados (AR-4).
13. Abrir o menu da arena → "Finalizar Duelo" → modal avisa a exclusão permanente; confirmar remove o duelo e volta para a Home; cancelar mantém PV/turno/fase intactos (AR-11).

## 5. Regras aplicáveis

- `.ai/rules/scope.md` — sempre.
- `.ai/rules/app.md` — cálculo e faixa de PV ficam **só** no domínio; view/componente não reimplementam.
- `.ai/rules/tests.md` — cada branch novo (operação, fase, timer) com teste.
- `.ai/rules/nativephp-docs.md` — arquitetura EDGE vigente.

Decisões: D3, D12, D17, D20, D27, D30. Ver `docs/nativephp-refactor/decisions.md`.

## 6. Skills

- `laravel-best-practices` — domínio e componente.
- `testing-best-practices` — cenários de PV/turno e factories.
- `nativephp-mobile-ui` (vendor) — `modal`, `chip`, `button`, `slider`; conferir `#[Poll]` e `#[On]`.
- `tailwindcss-development` — classes utilitárias da view.

## 7. Arquivos a inspecionar antes de editar

- `app/NativeComponents/DuelArena.php`
- `resources/views/native/duel-arena.blade.php`
- `app/Models/Duel.php` (fases, turno, timer, eventos), `app/Models/DuelPlayer.php`
- `app/Enums/DuelPhase.php`, `app/Models/Setting.php`
- `tests/Feature/DuelArenaScreenTest.php`, `DuelTurnDomainTest.php`, `LifePointsTest.php`
- `docs/design/arena.html`, `docs/design/multi_duelists.html`
- `docs/tarefas/018-…`, `docs/tarefas/019-…`

## 8. Registro de execução

| Data | Agente | O que mudou | Comandos | Resultado |
|---|---|---|---|---|
| 2026-11-17 | auditoria | Arquivo criado a partir do código atual e das tarefas 007–021/028/029 | leitura de código e log do device | 10 pendências abertas |
| 2026-11-17 | device | `moto_g56_5G`: navegação Home → RecentDuels → DuelSetup → DuelArena → AppearanceSettings → Home com render de 3–12 ms | `edge-nav.log` | navegação ok; checklist funcional pendente |
| 2026-11-24 | registro | AR-11 aberta ("Finalizar Duelo" com menu + modal, exclusão em cascata, volta para a Home); AR-3 fora de escopo por D30; AR-4 ajustado (duelo em andamento) | leitura de código | pendências abertas |
| 2026-11-25 | implementação | AR-11: menu `NavAction` com "Finalizar Duelo", modal de confirmação, `replace('/')` e exclusão em cascata; stub quebrado `DuelArena::finishDuel()` substituído | `php artisan test --compact tests/Feature/DuelArenaScreenTest.php`, `vendor/bin/pint --dirty --format agent`, `php artisan native:validate`, `vendor/bin/phpstan analyse app/NativeComponents/DuelArena.php`, `php artisan test --compact` | 4/4 novos, 52/52 nas telas e 179/179 na suíte; validação no device pendente |
| 2026-11-25 | registro | AR-12 aberta: card do sorteio permanece fixo na arena; trocar por modal com o nome sorteado e botão OK que limpa o resultado | leitura de código | pendência aberta |
| 2026-11-25 | implementação | AR-12: resultado do sorteio movido para modal com nome, nota e OK; `dismissDrawResult()` fecha e limpa `$firstPlayerDrawn`; card inline removido | `php artisan test --compact tests/Feature/DuelArenaScreenTest.php`, `vendor/bin/pint --dirty --format agent`, `php artisan native:validate`, `vendor/bin/phpstan analyse app/NativeComponents/DuelArena.php`, `php artisan test --compact` | 45/45 na tela e 185/185 na suíte; validação no device pendente |
| 2026-11-25 | correção | Device `moto_g56_5G`: tocar em "Sorteio" não abria nada. Causa: `native:modal` montado dentro de `@if`, então o modal era inserido na árvore só no toque; no aparelho ele não é apresentado. Correção: modal sempre montado com `:visible="$showDrawResult"` (padrão documentado), conteúdo incondicional. Mesmo ajuste aplicado aos modais de "Finalizar Duelo" (AR-11), exclusão de lembrete (LE-3) e exclusão de duelo (DR-2), que usavam `@if` | `php artisan test --compact tests/Feature/DuelArenaScreenTest.php tests/Feature/DuelToolsScreenTest.php tests/Feature/RecentDuelsTest.php`, `vendor/bin/pint --dirty --format agent`, `php artisan native:validate`, `vendor/bin/phpstan analyse ...` | 69/69 nas três telas; validação no device pendente |
| 2026-11-26 | device | Validação no aparelho `ZF525FLTVF` (fuso America/Sao_Paulo): AR-12 — "Sorteio" abre modal com "2 começa." + nota de auxílio + OK; OK fecha e o resultado não permanece; AR-11 — ⋮ → "Finalizar Duelo" abre o modal com o aviso e Cancelar mantém o duelo. Screenshots `val-ar12-modal.png`, `val-ar12-ok.png`, `val-ar11-modal.png` | `php artisan native:status android --json`, `native:screenshot`, `adb shell uiautomator dump`, `adb shell input tap` | AR-12 validado; AR-11 parcial (confirmação destrutiva não exercitada) |
| 2026-11-26 | implementação | AR-13: calculadora redesenhada com visor formatado (valor + PV atual → prévia do resultado), teclado próprio 0–9 (`C`, `⌫`), presets 500/1.000/2.000/4.000 que substituem o valor, operações Somar/Subtrair/Definir e botão de ação com rótulo/variante do modo; AR-14: PV do jogador com `text-theme-on-surface` | `php artisan test --compact tests/Feature/DuelArenaScreenTest.php`, `vendor/bin/pint --dirty --format agent`, `php artisan native:validate`, `vendor/bin/phpstan analyse app/NativeComponents/DuelArena.php` | 54/54 na tela e 194/194 na suíte; validação no device pendente |
