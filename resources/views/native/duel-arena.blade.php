<native:column class="w-full h-full">
    <native:scroll-view class="w-full flex-1">
        <native:column class="w-full gap-3 p-3">

            {{-- Phase ribbon --}}
            <native:column class="w-full gap-2 rounded-xl bg-theme-surface-variant p-3">
                <native:row class="w-full items-center justify-between">
                    <native:text class="font-bold text-theme-gold">{{ $duel->turnLabel() }}</native:text>
                    <native:text class="text-theme-on-surface-variant">{{ $turnOwner }}</native:text>
                    <native:row class="items-center gap-2">
                        <native:text class="font-bold text-theme-primary">{{ $timerRemaining }}</native:text>
                        <native:pressable
                            :menu="$finishMenu"
                            a11y-label="Opções do duelo"
                            class="w-9 h-9 items-center justify-center rounded-lg bg-theme-surface"
                        >
                            <native:icon ios="ellipsis" android="more_vert" :size="20" class="text-theme-on-surface" />
                        </native:pressable>
                    </native:row>
                </native:row>

                <native:row class="w-full gap-1 flex-wrap">
                    @foreach ($phases as $index => $phase)
                        <native:button
                            label="{{ $phase->value }}"
                            size="sm"
                            variant="{{ $currentPhase === $phase ? 'primary' : 'secondary' }}"
                            a11y-label="Fase {{ $phase->label() }}"
                            @press="setPhase({{ $index }})"
                        />
                    @endforeach
                </native:row>

                <native:row class="w-full items-center justify-between">
                    <native:button label="Turno" icon="arrow.right" size="sm" @press="advanceTurn" />
                    <native:button
                        label="{{ $timerRunning ? 'Pausar' : 'Iniciar' }}"
                        icon="{{ $timerRunning ? 'pause' : 'play' }}"
                        size="sm"
                        @press="toggleTimer"
                    />
                    <native:button label="Zerar" icon="arrow.counterclockwise" size="sm" @press="resetTimer" />
                    <native:button
                        icon="arrow.uturn.backward"
                        size="sm"
                        a11y-label="Desfazer última alteração"
                        :disabled="! $canUndo"
                        @press="undo"
                    />
                    <native:button
                        icon="arrow.uturn.forward"
                        size="sm"
                        a11y-label="Refazer alteração desfeita"
                        :disabled="! $canRedo"
                        @press="redo"
                    />
                </native:row>

                <native:text class="text-sm text-theme-on-surface-variant">
                    @if ($lastEvent)
                        <native:text class="text-theme-on-surface">{{ $lastEvent->duelPlayer->name }}</native:text>
                        <native:text class="text-theme-damage">{{ $lastEvent->signedAmount() < 0 ? '' : '+' }}{{ $lastEvent->signedAmount() }}</native:text>
                    @else
                        Nenhuma alteração
                    @endif
                </native:text>
            </native:column>

            {{-- Players --}}
            @foreach ($players as $player)
                <native:column class="w-full gap-2 rounded-xl bg-theme-surface p-3">
                    <native:row class="w-full items-center justify-between">
                        <native:text class="font-bold text-theme-primary">{{ $player->name }}</native:text>
                        <native:text class="text-sm text-theme-on-surface-variant">{{ $player->seatLabel() }}</native:text>
                    </native:row>

                    <native:text class="text-4xl font-extrabold text-center text-theme-on-surface" font="display">
                        {{ $player->life_points }}
                    </native:text>

                    <native:row class="w-full gap-1 flex-wrap">
                        <native:button
                            label="−1000"
                            variant="destructive"
                            size="sm"
                            class="flex-1"
                            @press="subtract({{ $player->id }}, 1000)"
                        />
                        <native:button
                            label="−500"
                            variant="destructive"
                            size="sm"
                            class="flex-1"
                            @press="subtract({{ $player->id }}, 500)"
                        />
                        <native:button
                            label="+500"
                            variant="success"
                            size="sm"
                            class="flex-1"
                            @press="add({{ $player->id }}, 500)"
                        />
                        <native:button
                            label="+1000"
                            variant="success"
                            size="sm"
                            class="flex-1"
                            @press="add({{ $player->id }}, 1000)"
                        />
                    </native:row>

                    <native:row class="w-full gap-1 flex-wrap">
                        <native:button label="÷2" size="sm" class="flex-1" @press="halve({{ $player->id }})" />
                        <native:button label="×2" size="sm" class="flex-1" @press="doubleLifePoints({{ $player->id }})" />
                        <native:button
                            label="Calc"
                            size="sm"
                            class="flex-1"
                            @press="openLifePointCalculator({{ $player->id }})"
                        />
                        <native:button label="Rest." size="sm" class="flex-1" @press="restore({{ $player->id }})" />
                    </native:row>

                    <native:row class="w-full items-center justify-end gap-2">
                        <native:button
                            icon="arrow.up"
                            size="sm"
                            variant="ghost"
                            a11y-label="Mover {{ $player->name }} para cima"
                            @press="movePlayer({{ $player->id }}, 'up')"
                        />
                        <native:button
                            icon="arrow.down"
                            size="sm"
                            variant="ghost"
                            a11y-label="Mover {{ $player->name }} para baixo"
                            @press="movePlayer({{ $player->id }}, 'down')"
                        />
                    </native:row>

                    <native:button
                        label="Editar identidade"
                        variant="ghost"
                        size="sm"
                        class="w-full"
                        @press="editPlayerIdentity({{ $player->id }})"
                    />
                </native:column>
            @endforeach

            {{-- Tools --}}
            <native:row class="w-full gap-2 flex-wrap">
                <native:button
                    label="Dados"
                    icon="casino"
                    variant="secondary"
                    class="flex-1"
                    @navigate="'/duel/'.$duel->id.'/dice'"
                />
                <native:button
                    label="Moeda"
                    icon="toll"
                    variant="secondary"
                    class="flex-1"
                    @navigate="'/duel/'.$duel->id.'/coin'"
                />
                <native:button
                    label="Lembretes"
                    icon="bell"
                    variant="secondary"
                    class="flex-1"
                    @navigate="'/duel/'.$duel->id.'/reminders'"
                />
            </native:row>

            <native:row class="w-full gap-2 flex-wrap">
                <native:button label="Sorteio" icon="dice" variant="ghost" class="flex-1" @press="drawFirstPlayer" />
                <native:button label="Vibração" icon="waveform" variant="ghost" class="flex-1" @press="toggleHapticFeedback" />
            </native:row>

            @error('amount')
                <native:text class="text-sm text-theme-destructive">{{ $message }}</native:text>
            @enderror

            @error('hapticFeedback')
                <native:text class="text-sm text-theme-destructive">{{ $message }}</native:text>
            @enderror

            @error('phase')
                <native:text class="text-sm text-theme-destructive">{{ $message }}</native:text>
            @enderror

            @error('layout')
                <native:text class="text-sm text-theme-destructive">{{ $message }}</native:text>
            @enderror
        </native:column>
    </native:scroll-view>

    {{-- Life point calculator --}}
    <native:modal :visible="$calculatorPlayerId !== null" @dismiss="closeLifePointCalculator">
        <native:column class="w-full gap-3 p-4">
            <native:row class="w-full items-center justify-between">
                <native:column class="gap-1">
                    <native:text class="text-xs font-bold uppercase text-theme-on-surface-variant">
                        {{ $calculatorPlayer?->name ?? '' }}
                    </native:text>
                    <native:text
                        class="text-base font-bold {{ $calculatorOperation === 'subtract' ? 'text-theme-damage' : ($calculatorOperation === 'add' ? 'text-theme-heal' : 'text-theme-gold') }}"
                    >
                        {{ $calculatorOperation === 'subtract' ? 'Aplicar dano' : ($calculatorOperation === 'add' ? 'Recuperar PV' : 'Definir PV') }}
                    </native:text>
                </native:column>

                <native:pressable
                    a11y-label="Fechar calculadora"
                    class="w-9 h-9 items-center justify-center rounded-lg bg-theme-surface"
                    @press="closeLifePointCalculator"
                >
                    <native:icon ios="xmark" android="close" :size="18" class="text-theme-on-surface" />
                </native:pressable>
            </native:row>

            {{-- Display --}}
            <native:column class="w-full gap-1 rounded-xl border border-theme-outline bg-theme-background p-3">
                <native:row class="w-full items-end justify-between">
                    <native:text class="text-xs font-bold uppercase text-theme-on-surface-variant">Valor</native:text>
                    <native:row class="items-baseline gap-1">
                        <native:text class="text-3xl font-bold text-theme-on-surface" font="display">
                            {{ $calculatorDisplay }}
                        </native:text>
                        <native:text class="text-xs font-bold text-theme-primary">PV</native:text>
                    </native:row>
                </native:row>

                @if ($calculatorPreview !== null)
                    <native:row class="w-full items-center justify-end gap-2">
                        <native:text class="text-sm text-theme-on-surface-variant">
                            {{ number_format($calculatorPlayer->life_points, 0, ',', '.') }}
                        </native:text>
                        <native:text class="text-sm text-theme-on-surface-variant">→</native:text>
                        <native:text class="text-xl font-bold text-theme-primary" font="display">
                            {{ number_format($calculatorPreview, 0, ',', '.') }}
                        </native:text>
                    </native:row>
                @endif
            </native:column>

            <native:row class="w-full gap-2 flex-wrap">
                @foreach ($calculatorOperations as $index => $operation)
                    <native:chip
                        label="{{ $operation['label'] }}"
                        :selected="$calculatorOperation === $operation['value']"
                        @press="setCalculatorOperation({{ $index }})"
                    />
                @endforeach
            </native:row>

            {{-- Presets replace the current value --}}
            <native:row class="w-full gap-2">
                @foreach ($calculatorPresets as $preset)
                    <native:pressable
                        a11y-label="Usar {{ number_format($preset, 0, ',', '.') }}"
                        class="flex-1 h-8 items-center justify-center rounded-lg border border-theme-outline bg-theme-surface-variant"
                        @press="applyCalculatorPreset({{ $preset }})"
                    >
                        <native:text class="text-xs font-bold text-theme-on-surface">
                            {{ number_format($preset, 0, ',', '.') }}
                        </native:text>
                    </native:pressable>
                @endforeach
            </native:row>

            {{-- Keypad --}}
            @foreach ([[7, 8, 9], [4, 5, 6], [1, 2, 3]] as $keypadRow)
                <native:row class="w-full gap-2">
                    @foreach ($keypadRow as $digit)
                        <native:pressable
                            a11y-label="{{ $digit }}"
                            class="flex-1 h-12 items-center justify-center rounded-lg border border-theme-outline bg-theme-surface"
                            @press="appendCalculatorDigit({{ $digit }})"
                        >
                            <native:text class="text-xl font-bold text-theme-on-surface">{{ $digit }}</native:text>
                        </native:pressable>
                    @endforeach
                </native:row>
            @endforeach

            <native:row class="w-full gap-2">
                <native:pressable
                    a11y-label="Limpar valor"
                    class="flex-1 h-12 items-center justify-center rounded-lg border border-theme-damage bg-theme-surface"
                    @press="clearCalculatorInput"
                >
                    <native:text class="text-sm font-bold uppercase text-theme-damage">C</native:text>
                </native:pressable>
                <native:pressable
                    a11y-label="0"
                    class="flex-1 h-12 items-center justify-center rounded-lg border border-theme-outline bg-theme-surface"
                    @press="appendCalculatorDigit(0)"
                >
                    <native:text class="text-xl font-bold text-theme-on-surface">0</native:text>
                </native:pressable>
                <native:pressable
                    a11y-label="Apagar último dígito"
                    class="flex-1 h-12 items-center justify-center rounded-lg border border-theme-outline bg-theme-surface"
                    @press="backspaceCalculatorInput"
                >
                    <native:icon ios="delete.left" android="backspace" :size="20" class="text-theme-on-surface" />
                </native:pressable>
            </native:row>

            @error('input')
                <native:text class="text-sm text-theme-destructive">{{ $message }}</native:text>
            @enderror

            @error('operation')
                <native:text class="text-sm text-theme-destructive">{{ $message }}</native:text>
            @enderror

            <native:row class="w-full gap-2">
                <native:button label="Cancelar" variant="ghost" class="flex-1" @press="closeLifePointCalculator" />
                <native:button
                    label="Aplicar"
                    variant="{{ $calculatorOperation === 'subtract' ? 'destructive' : ($calculatorOperation === 'add' ? 'success' : 'primary') }}"
                    class="flex-1"
                    @press="applyLifePointCalculation({{ $calculatorPlayerId ?? 0 }})"
                />
            </native:row>
        </native:column>
    </native:modal>

    {{-- Player identity --}}
    <native:modal :visible="$editingPlayerId !== null" @dismiss="cancelPlayerIdentityEdit">
        <native:column class="w-full gap-3 p-4">
            <native:text class="text-lg font-bold text-theme-on-surface">Identidade do participante</native:text>

            <native:outlined-text-input
                class="w-full"
                label="Nome"
                placeholder="Jogador"
                max-length="40"
                native:model.debounce.300ms="editingPlayerName"
            />

            <native:text class="text-sm text-theme-on-surface-variant">Cor de identificação</native:text>
            <native:row class="w-full gap-2 flex-wrap">
                @foreach ($playerAccents as $index => $accent)
                    <native:pressable
                        class="w-8 h-8 rounded-full border-2 {{ $editingPlayerColor === $accent['key'] ? 'border-theme-on-surface' : 'border-transparent' }}"
                        a11y-label="Cor {{ $accent['label'] }}"
                        @press="setEditingPlayerColor({{ $index }})"
                    >
                        <native:column class="w-full h-full rounded-full bg-theme-player-{{ $accent['key'] }}"></native:column>
                    </native:pressable>
                @endforeach
            </native:row>

            <native:text class="text-sm text-theme-on-surface-variant">Ícone</native:text>
            <native:row class="w-full gap-2 flex-wrap">
                @foreach ($playerIcons as $index => $icon)
                    <native:chip
                        ios-icon="{{ $icon['ios'] }}"
                        android-icon="{{ $icon['android'] }}"
                        :selected="$editingPlayerIcon === $icon['key']"
                        a11y-label="Ícone {{ $icon['label'] }}"
                        @press="setEditingPlayerIcon({{ $index }})"
                    />
                @endforeach
            </native:row>

            @error('editingPlayerName')
                <native:text class="text-sm text-theme-destructive">{{ $message }}</native:text>
            @enderror

            @error('editingPlayerColor')
                <native:text class="text-sm text-theme-destructive">{{ $message }}</native:text>
            @enderror

            @error('editingPlayerIcon')
                <native:text class="text-sm text-theme-destructive">{{ $message }}</native:text>
            @enderror

            <native:row class="w-full gap-2">
                <native:button label="Cancelar" variant="ghost" class="flex-1" @press="cancelPlayerIdentityEdit" />
                <native:button label="Salvar" variant="primary" class="flex-1" @press="savePlayerIdentity" />
            </native:row>
        </native:column>
    </native:modal>

    <native:modal :visible="$showDrawResult" @dismiss="dismissDrawResult">
        <native:column class="w-full gap-3 p-4">
            <native:text class="text-lg font-bold text-theme-on-surface">Sorteio</native:text>
            <native:text class="text-xl">{{ $firstPlayerDrawn }} começa.</native:text>
            <native:text class="text-sm text-theme-on-surface-variant">
                O sorteio é apenas um auxílio; sigam o formato aplicável.
            </native:text>

            <native:button label="OK" variant="primary" class="w-full" @press="dismissDrawResult" />
        </native:column>
    </native:modal>

    <native:modal :visible="$showFinishConfirm" @dismiss="cancelFinish">
        <native:column class="w-full gap-3 p-4">
            <native:text class="text-lg font-bold text-theme-on-surface">Finalizar Duelo?</native:text>
            <native:text class="text-theme-on-surface-variant">
                Todos os dados deste duelo serão apagados permanentemente: jogadores, pontos de vida, dados, moedas e lembretes.
            </native:text>

            <native:row class="w-full gap-2">
                <native:button label="Cancelar" variant="ghost" class="flex-1" @press="cancelFinish" />
                <native:button label="Finalizar Duelo" variant="destructive" class="flex-1" @press="finishDuel" />
            </native:row>
        </native:column>
    </native:modal>
</native:column>
