<?php

namespace App;

use Carbon\CarbonImmutable;
use DateTimeInterface;
use Native\Mobile\Facades\Device;

/**
 * Formats stored UTC timestamps in the phone's own timezone.
 *
 * The database keeps UTC; only what the user reads is converted. The zone is
 * resolved once per application instance because Device::getTimezone() calls
 * the native bridge and the lists format one row at a time.
 */
class DeviceClock
{
    private ?string $timezone = null;

    public function timezone(): string
    {
        return $this->timezone ??= Device::getTimezone() ?? (string) config('app.timezone');
    }

    public function format(DateTimeInterface $value, string $format = 'd/m/Y H:i'): string
    {
        return CarbonImmutable::instance($value)
            ->setTimezone($this->timezone())
            ->format($format);
    }
}
