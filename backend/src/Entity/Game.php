<?php

namespace App\Entity;

use App\Config\GameStatus;
use App\Repository\GameRepository;
use Doctrine\DBAL\Types\Types;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: GameRepository::class)]
class Game
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME, unique: true)]
    private Uuid $id;

    #[ORM\Column(type: UuidType::NAME, nullable: true)]
    private ?Uuid $userId = null;

    #[ORM\Column(type: Types::SMALLINT)]
    private int $score;

    #[ORM\Column]
    private \DateTime $startDateTime;

    #[ORM\Column(nullable: true)]
    private ?\DateTime $endDateTime = null;

    #[ORM\Column(enumType: GameStatus::class)]
    private GameStatus $gameStatus;

    #[ORM\OneToMany(targetEntity: GameRound::class, mappedBy: 'game')]
    private Collection $gameRounds;

    public function __construct()
    {
        $this->id = Uuid::v7();
        $this->score = 0;
        $this->startDateTime = new \DateTime();
        $this->gameStatus = GameStatus::Ongoing;
        $this->gameRounds = new ArrayCollection();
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

    public function getUserId(): ?Uuid
    {
        return $this->userId;
    }

    public function setUserId(?Uuid $userId): static
    {
        $this->userId = $userId;

        return $this;
    }

    public function getScore(): int
    {
        return $this->score;
    }

    public function setScore(int $score): static
    {
        $this->score = $score;

        return $this;
    }

    public function getStartDateTime(): \DateTime
    {
        return $this->startDateTime;
    }

    public function setStartDateTime(\DateTime $startDateTime): static
    {
        $this->startDateTime = $startDateTime;

        return $this;
    }

    public function getEndDateTime(): ?\DateTime
    {
        return $this->endDateTime;
    }

    public function setEndDateTime(?\DateTime $endDateTime): static
    {
        $this->endDateTime = $endDateTime;

        return $this;
    }

    public function getGameStatus(): GameStatus
    {
        return $this->gameStatus;
    }

    public function setGameStatus(GameStatus $gameStatus): static
    {
        $this->gameStatus = $gameStatus;

        return $this;
    }

    public function getGameRounds(): Collection
    {
        return $this->gameRounds;
    }

    public function addGameRound(GameRound $gameRound): static
    {
        if (!$this->gameRounds->contains($gameRound)) {
            $this->gameRounds->add($gameRound);
            $gameRound->setGame($this);
        }

        return $this;
    }
}