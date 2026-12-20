<?php

namespace App\Enum;

enum ReleaseType: string
{
    case Album = 'album';
    case Single = 'single';
    case Ep = 'ep';
    case Live = 'live';

    public function label(): string
    {
        return match ($this) {
            self::Album => 'Album',
            self::Single => 'Single',
            self::Ep => 'EP',
            self::Live => 'Album live',
        };
    }
}
