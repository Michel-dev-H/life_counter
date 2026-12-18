<?php

use App\Models\Duel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Native\Mobile\Facades\Device;
use Native\Mobile\Testing\Native;

uses(RefreshDatabase::class);

it('shows duel dates in the device timezone', function () {
    Device::shouldReceive('getTimezone')->andReturn('America/Sao_Paulo');

    $duel = Duel::startWith([['name' => 'Ana']]);
    $duel->created_at = '2026-11-20 14:35:00';
    $duel->save();

    Native::visit('/duels')->assertSee('Iniciado em 20/11/2026 11:35');
});

it('falls back to the application timezone without a device timezone', function () {
    Device::shouldReceive('getTimezone')->andReturnNull();

    $duel = Duel::startWith([['name' => 'Ana']]);
    $duel->created_at = '2026-11-20 14:35:00';
    $duel->save();

    Native::visit('/duels')->assertSee('Iniciado em 20/11/2026 14:35');
});

it('shows dice and coin history in the device timezone', function () {
    Device::shouldReceive('getTimezone')->andReturn('America/Sao_Paulo');

    $duel = Duel::startWith([['name' => 'Ana']]);

    $roll = $duel->rollDice(1);
    $roll->created_at = '2026-11-20 14:35:00';
    $roll->save();

    $flip = $duel->flipCoin();
    $flip->created_at = '2026-11-20 14:35:00';
    $flip->save();

    Native::visit('/duel/'.$duel->id.'/dice')->assertSee('11:35:00');
    Native::visit('/duel/'.$duel->id.'/coin')->assertSee('11:35:00');
});
