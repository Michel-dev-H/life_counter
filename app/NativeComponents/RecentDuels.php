<?php

namespace App\NativeComponents;

use App\DeviceClock;
use App\Models\Duel;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

class RecentDuels extends NativeComponent
{
    public ?int $confirmingDeleteId = null;

    public function navTitle(): string
    {
        return 'Duelos Recentes';
    }

    public function requestDelete(int $duelId): void
    {
        $this->confirmingDeleteId = $duelId;
    }

    public function cancelDelete(): void
    {
        $this->confirmingDeleteId = null;
    }

    public function deleteDuel(): void
    {
        $duel = $this->confirmingDeleteId === null
            ? null
            : Duel::find($this->confirmingDeleteId);

        $this->confirmingDeleteId = null;

        $duel?->delete();
    }

    public function render(): View
    {
        return view('native.recent-duels', [
            'clock' => app(DeviceClock::class),
            'duels' => Duel::query()
                ->with(['duelPlayers' => fn ($query) => $query->orderBy('seat')])
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->limit(5)
                ->get(),
        ]);
    }
}
