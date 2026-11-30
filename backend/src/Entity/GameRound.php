<?php

namespace App\Entity;

use App\Config\RoundStatus;
use App\Repository\GameRoundRepository;
use Doctrine\DBAL\Types\Types;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Serializer\Attribute\Ignore;

#[ORM\Entity(repositoryClass: GameRoundRepository::class)]
class GameRound
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME, unique: true)]
    private Uuid $id;

    #[ORM\Column(type: Types::SMALLINT)]
    private int $round;

    #[ORM\Column(enumType: RoundStatus::class)]
    private RoundStatus $roundStatus;

    #[ORM\Column(type: Types::SMALLINT)]
    private int $attempts;

    #[Ignore]
    #[ORM\ManyToOne(targetEntity: Game::class, inversedBy: 'gameRounds')]
    private Game $game;

    #[Ignore]
    #[ORM\ManyToOne(targetEntity: Figure::class, inversedBy: 'gameRounds')]
    private ?Figure $figure;

    public function __construct(Game $game)
    {
        $this->id = Uuid::v7();
        $this->round = 0;
        $this->attempts = 0;
        $this->roundStatus = RoundStatus::Ongoing;
        $this->game = $game;
        $game->addGameRound($this);
        //$this->figure = $figure;
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function setId(Uuid $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getRound(): ?int
    {
        return $this->round;
    }

    public function setRound(int $round): static
    {
        $this->round = $round;

        return $this;
    }

    public function getRoundStatus(): ?RoundStatus
    {
        return $this->roundStatus;
    }

    public function setRoundStatus(RoundStatus $roundStatus): static
    {
        $this->roundStatus = $roundStatus;

        return $this;
    }

    public function getAttempts(): ?int
    {
        return $this->attempts;
    }

    public function setAttempts(int $attempts): static
    {
        $this->attempts = $attempts;

        return $this;
    }

    public function getGame(): Game 
    {
        return $this->game;
    }

    public function setGame(Game $game): static
    {
        $this->game = $game;

        return $this;
    }

    public function getFigure(): Figure
    {
        return $this->figure;
    }

    public function setFigure(Figure $figure): static
    {
        $this->figure = $figure;

        return $this;
    }
}