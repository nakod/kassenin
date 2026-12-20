<?php

namespace App\Enum;

enum VideoCategory: string
{
    case Clip = 'clip';
    case Live = 'live';
    case BehindTheScenes = 'coulisses';
    case Testimony = 'temoignage';
}
