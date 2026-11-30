<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\GameService;
use Symfony\Component\Serializer\SerializerInterface;

final class GameController
{
    #[Route('/api/game', methods: ['GET'])]
    public function newGame(GameService $gameService, SerializerInterface $serializer): JsonResponse
    {
        $game = $gameService->create();

        $jsonContent = $serializer->serialize($game, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }
}