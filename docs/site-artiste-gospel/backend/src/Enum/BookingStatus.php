<?php

namespace App\Enum;

enum BookingStatus: string
{
    case New = 'nouvelle';
    case InProgress = 'en_cours';
    case Accepted = 'acceptee';
    case Declined = 'refusee';
}
