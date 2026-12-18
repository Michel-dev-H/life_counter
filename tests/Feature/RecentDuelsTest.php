<?php

use App\Models\CoinFlip;
use App\Models\DiceRoll;
use App\Models\Duel;
use App\Models\DuelPlayer;
use App\Models\LifePointEvent;
use App\Models\Reminder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Native\Mobile\Testing\Native;

uses(RefreshDatabase::class);

it('lists the most recent duels with their players', function () {
    $older = Duel::startWith([['name' => 'Ana'], ['name' => 'Bruno']]);
    $newer = Duel::startWith([['name' => 'Carla']]);

    Native::visit('/duels')
        ->assertSee('Duelo #'.$newer->id)
        ->assertSee('Carla')
        ->assertSee('Duelo #'.$older->id)
        ->assertSee('Ana vs Bruno');
});

it('shows an empty state when no duel exists yet', function () {
    Native::visit('/duels')
        ->assertSee('Nenhum duelo ainda');
});

it('opens the arena of the chosen duel', function () {
    $duel = Duel::startWith([['name' => 'Ana']]);

    Native::visit('/duels')
        ->tap('Duelo #'.$duel->id)
        ->assertNavigatedTo('/duel/'.$duel->id);
});

it('shows when each duel started', function () {
    $duel = Duel::startWith([['name' => 'Ana']]);
    $duel->created_at = '2026-11-20 14:35:00';
    $duel->save();

    Native::visit('/duels')->assertSee('Iniciado em 20/11/2026 14:35');
});

it('shows the swipe hint and the delete action', function () {
    $duel = Duel::startWith([['name' => 'Ana']]);

    Native::visit('/duels')
        ->assertSee('Deslize para excluir')
        ->assertElement('list_item', function (array $node): bool {
            $actions = $node['props']['trailing_actions_json'] ?? '';

            return str_contains($actions, '"label":"Excluir"')
                && str_contains($actions, '"role":"destructive"');
        });
});

it('asks for confirmation before deleting a duel', function () {
    $duel = Duel::startWith([['name' => 'Ana']]);

    $screen = Native::visit('/duels')
        ->call('requestDelete', $duel->id)
        ->assertSet('confirmingDeleteId', $duel->id)
        ->assertSee('Excluir duelo #'.$duel->id.'?');

    $screen->call('cancelDelete');

    expect(Duel::find($duel->id))->not->toBeNull();
});

it('does not delete without a confirmation target', function () {
    $duel = Duel::startWith([['name' => 'Ana']]);

    Native::visit('/duels')->call('deleteDuel');

    expect(Duel::find($duel->id))->not->toBeNull();
});

it('deletes the duel and every related record in cascade', function () {
    $duel = Duel::startWith([['name' => 'Ana'], ['name' => 'Bruno']]);
    $playerIds = $duel->duelPlayers()->pluck('id');

    $duel->duelPlayers()->first()->subtractLifePoints(500);
    $duel->rollDice(2);
    $duel->flipCoin();
    $duel->reminders()->create(['name' => 'Efeito']);

    $other = Duel::startWith([['name' => 'Caio']]);

    Native::visit('/duels')
        ->call('requestDelete', $duel->id)
        ->call('deleteDuel');

    expect(Duel::find($duel->id))->toBeNull()
        ->and(DuelPlayer::where('duel_id', $duel->id)->count())->toBe(0)
        ->and(LifePointEvent::whereIn('duel_player_id', $playerIds)->count())->toBe(0)
        ->and(DiceRoll::where('duel_id', $duel->id)->count())->toBe(0)
        ->and(CoinFlip::where('duel_id', $duel->id)->count())->toBe(0)
        ->and(Reminder::where('duel_id', $duel->id)->count())->toBe(0)
        ->and(Duel::find($other->id))->not->toBeNull();
});
