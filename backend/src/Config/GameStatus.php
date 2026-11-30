<?php

namespace App\Config;

enum GameStatus: string
{
    case Ongoing = 'ONGOING';
    case Finished = 'FINISHED';
}