<?php

namespace App\Entity;

use App\Enum\ReleaseType;
use App\Repository\AlbumRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/** Album, single, EP ou album live, avec ses liens de streaming. */
#[ORM\Entity(repositoryClass: AlbumRepository::class)]
class Album
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 160)]
    #[Assert\NotBlank]
    private string $title = '';

    #[ORM\Column(length: 180, unique: true)]
    private string $slug = '';

    #[ORM\Column(enumType: ReleaseType::class)]
    private ReleaseType $type = ReleaseType::Album;

    #[ORM\Column(type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $releaseDate = null;

    #[ORM\Column(length: 120, nullable: true)]
    private ?string $label = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $coverImage = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    /** Mis en avant en haut du site (un seul à la fois de préférence). */
    #[ORM\Column]
    private bool $featured = false;

    #[ORM\Column]
    private bool $published = true;

    #[ORM\Column(length: 255, nullable: true)] private ?string $spotifyUrl = null;
    #[ORM\Column(length: 255, nullable: true)] private ?string $appleMusicUrl = null;
    #[ORM\Column(length: 255, nullable: true)] private ?string $youtubeMusicUrl = null;
    #[ORM\Column(length: 255, nullable: true)] private ?string $deezerUrl = null;
    #[ORM\Column(length: 255, nullable: true)] private ?string $boomplayUrl = null;

    /** @var Collection<int, Track> */
    #[ORM\OneToMany(targetEntity: Track::class, mappedBy: 'album', cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['position' => 'ASC'])]
    private Collection $tracks;

    public function __construct() { $this->tracks = new ArrayCollection(); }

    public function getId(): ?int { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function setTitle(string $v): static { $this->title = $v; return $this; }
    public function getSlug(): string { return $this->slug; }
    public function setSlug(string $v): static { $this->slug = $v; return $this; }
    public function getType(): ReleaseType { return $this->type; }
    public function setType(ReleaseType $v): static { $this->type = $v; return $this; }
    public function getReleaseDate(): ?\DateTimeImmutable { return $this->releaseDate; }
    public function setReleaseDate(?\DateTimeImmutable $v): static { $this->releaseDate = $v; return $this; }
    public function getLabel(): ?string { return $this->label; }
    public function setLabel(?string $v): static { $this->label = $v; return $this; }
    public function getCoverImage(): ?string { return $this->coverImage; }
    public function setCoverImage(?string $v): static { $this->coverImage = $v; return $this; }
    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $v): static { $this->description = $v; return $this; }
    public function isFeatured(): bool { return $this->featured; }
    public function setFeatured(bool $v): static { $this->featured = $v; return $this; }
    public function isPublished(): bool { return $this->published; }
    public function setPublished(bool $v): static { $this->published = $v; return $this; }
    public function getSpotifyUrl(): ?string { return $this->spotifyUrl; }
    public function setSpotifyUrl(?string $v): static { $this->spotifyUrl = $v; return $this; }
    public function getAppleMusicUrl(): ?string { return $this->appleMusicUrl; }
    public function setAppleMusicUrl(?string $v): static { $this->appleMusicUrl = $v; return $this; }
    public function getYoutubeMusicUrl(): ?string { return $this->youtubeMusicUrl; }
    public function setYoutubeMusicUrl(?string $v): static { $this->youtubeMusicUrl = $v; return $this; }
    public function getDeezerUrl(): ?string { return $this->deezerUrl; }
    public function setDeezerUrl(?string $v): static { $this->deezerUrl = $v; return $this; }
    public function getBoomplayUrl(): ?string { return $this->boomplayUrl; }
    public function setBoomplayUrl(?string $v): static { $this->boomplayUrl = $v; return $this; }

    /** Liens de streaming renseignés, dans l'ordre d'affichage. */
    public function getStreamingLinks(): array
    {
        return array_filter([
            'Spotify' => $this->spotifyUrl,
            'Apple Music' => $this->appleMusicUrl,
            'YouTube' => $this->youtubeMusicUrl,
            'Deezer' => $this->deezerUrl,
            'Boomplay' => $this->boomplayUrl,
        ]);
    }

    /** @return Collection<int, Track> */
    public function getTracks(): Collection { return $this->tracks; }
    public function addTrack(Track $t): static
    {
        if (!$this->tracks->contains($t)) { $this->tracks->add($t); $t->setAlbum($this); }
        return $this;
    }
    public function removeTrack(Track $t): static
    {
        if ($this->tracks->removeElement($t) && $t->getAlbum() === $this) { $t->setAlbum(null); }
        return $this;
    }

    public function __toString(): string { return $this->title; }
}
