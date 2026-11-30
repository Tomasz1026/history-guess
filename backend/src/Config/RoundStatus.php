<?php

namespace App\Config;

enum RoundStatus: string
{
    case Ongoing = 'ONGOING';
    case Guessed = 'GUESSED';
    case Failed = 'FAILED';
}