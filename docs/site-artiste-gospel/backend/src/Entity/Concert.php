<?php

namespace App\Entity;

use App\Repository\ConcertRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/** Date de concert ou de culte. */
#[ORM\Entity(repositoryClass: ConcertRepository::class)]
class Concert
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $startsAt;

    #[ORM\Column(length: 120)]
    private string $city = '';

    #[ORM\Column(length: 80)]
    private string $country = '';

    #[ORM\Column(length: 160, nullable: true)]
    private ?string $venue = null;

    #[ORM\Column(length: 160, nullable: true)]
    private ?string $organizer = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $ticketUrl = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $flyerImage = null;

    #[ORM\Column]
    private bool $published = true;

    public function __construct() { $this->startsAt = new \DateTimeImmutable('+1 month'); }

    public function getId(): ?int { return $this->id; }
    public function getStartsAt(): \DateTimeImmutable { return $this->startsAt; }
    public function setStartsAt(\DateTimeImmutable $v): static { $this->startsAt = $v; return $this; }
    public function getCity(): string { return $this->city; }
    public function setCity(string $v): static { $this->city = $v; return $this; }
    public function getCountry(): string { return $this->country; }
    public function setCountry(string $v): static { $this->country = $v; return $this; }
    public function getVenue(): ?string { return $this->venue; }
    public function setVenue(?string $v): static { $this->venue = $v; return $this; }
    public function getOrganizer(): ?string { return $this->organizer; }
    public function setOrganizer(?string $v): static { $this->organizer = $v; return $this; }
    public function getTicketUrl(): ?string { return $this->ticketUrl; }
    public function setTicketUrl(?string $v): static { $this->ticketUrl = $v; return $this; }
    public function getFlyerImage(): ?string { return $this->flyerImage; }
    public function setFlyerImage(?string $v): static { $this->flyerImage = $v; return $this; }
    public function isPublished(): bool { return $this->published; }
    public function setPublished(bool $v): static { $this->published = $v; return $this; }

    public function __toString(): string { return sprintf('%s — %s', $this->startsAt->format('d/m/Y'), $this->city); }
}
