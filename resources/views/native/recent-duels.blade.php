<native:column class="w-full h-full">
    @if ($duels->isEmpty())
        <native:column class="w-full h-full items-center justify-center gap-2 px-8">
            <native:text class="text-lg font-bold text-theme-on-surface text-center">Nenhum duelo ainda</native:text>
            <native:text class="text-theme-on-surface-variant text-center">
                Inicie uma nova partida para ter um histórico aqui.
            </native:text>
        </native:column>
    @else
        <native:text class="px-4 py-2 text-sm text-theme-on-surface-variant">
            Deslize para excluir
        </native:text>

        <native:list class="w-full flex-1">
            @foreach ($duels as $duel)
                <native:list-item
                    native:key="duel-{{ $duel->id }}"
                    :headline="'Duelo #'.$duel->id"
                    :overline="'Iniciado em '.$clock->format($duel->created_at)"
                    :supporting="$duel->duelPlayers->pluck('name')->implode(' vs ')"
                    trailingIcon="chevron.right"
                    :trailing-actions="[
                        [
                            'method' => 'requestDelete('.$duel->id.')',
                            'label' => 'Excluir',
                            'icon' => 'trash',
                            'role' => 'destructive',
                        ],
                    ]"
                    @navigate="'/duel/'.$duel->id"
                />
            @endforeach
        </native:list>
    @endif

    <native:modal :visible="$confirmingDeleteId !== null" @dismiss="cancelDelete">
        <native:column class="w-full gap-3 p-4">
            <native:text class="text-lg font-bold text-theme-on-surface">Excluir duelo #{{ $confirmingDeleteId }}?</native:text>
            <native:text class="text-theme-on-surface-variant">
                Todos os dados do duelo serão apagados permanentemente: jogadores, pontos de vida, dados, moedas e lembretes.
            </native:text>

            <native:row class="w-full gap-2">
                <native:button label="Cancelar" variant="ghost" class="flex-1" @press="cancelDelete" />
                <native:button label="Excluir duelo" variant="destructive" class="flex-1" @press="deleteDuel" />
            </native:row>
        </native:column>
    </native:modal>
</native:column>
