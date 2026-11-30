<?php

namespace App\Service;

use App\Entity\Game;
use App\Entity\GameRound;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\GameRepository;
use App\Repository\GameRoundRepository;

class GameService {
    public function __construct(
        private GameRepository $gameRepository,
        private GameRoundRepository $gameRoundRepository,
        private EntityManagerInterface $entityManager
    ) {
    }

    public function create(): Game {
        $game = new Game();
        $firstRound = new GameRound($game);

        $this->entityManager->persist($game);
        $this->entityManager->persist($firstRound);

        $this->entityManager->flush();

        return $game;
    }
}