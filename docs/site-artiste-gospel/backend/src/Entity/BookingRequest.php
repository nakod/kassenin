<?php

namespace App\Entity;

use App\Enum\BookingStatus;
use App\Repository\BookingRequestRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/** Demande d'invitation envoyée par une église ou un organisateur. */
#[ORM\Entity(repositoryClass: BookingRequestRepository::class)]
class BookingRequest
{
    public const EVENT_TYPES = [
        'Culte / célébration' => 'culte',
        'Concert' => 'concert',
        'Festival / convention' => 'festival',
        'Autre' => 'autre',
    ];

    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 120)]
    #[Assert\NotBlank, Assert\Length(max: 120)]
    private string $name = '';

    #[ORM\Column(length: 160, nullable: true)]
    #[Assert\Length(max: 160)]
    private ?string $organization = null;

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank, Assert\Email]
    private string $email = '';

    #[ORM\Column(length: 40, nullable: true)]
    #[Assert\Length(max: 40)]
    private ?string $phone = null;

    #[ORM\Column(length: 20)]
    #[Assert\Choice(choices: self::EVENT_TYPES)]
    private string $eventType = 'culte';

    #[ORM\Column(length: 160, nullable: true)]
    #[Assert\Length(max: 160)]
    private ?string $dateAndCity = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\Length(max: 4000)]
    private ?string $message = null;

    #[ORM\Column(enumType: BookingStatus::class)]
    private BookingStatus $status = BookingStatus::New;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $createdAt;

    public function __construct() { $this->createdAt = new \DateTimeImmutable(); }

    public function getId(): ?int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function setName(string $v): static { $this->name = $v; return $this; }
    public function getOrganization(): ?string { return $this->organization; }
    public function setOrganization(?string $v): static { $this->organization = $v; return $this; }
    public function getEmail(): string { return $this->email; }
    public function setEmail(string $v): static { $this->email = $v; return $this; }
    public function getPhone(): ?string { return $this->phone; }
    public function setPhone(?string $v): static { $this->phone = $v; return $this; }
    public function getEventType(): string { return $this->eventType; }
    public function setEventType(string $v): static { $this->eventType = $v; return $this; }
    public function getDateAndCity(): ?string { return $this->dateAndCity; }
    public function setDateAndCity(?string $v): static { $this->dateAndCity = $v; return $this; }
    public function getMessage(): ?string { return $this->message; }
    public function setMessage(?string $v): static { $this->message = $v; return $this; }
    public function getStatus(): BookingStatus { return $this->status; }
    public function setStatus(BookingStatus $v): static { $this->status = $v; return $this; }
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
}
