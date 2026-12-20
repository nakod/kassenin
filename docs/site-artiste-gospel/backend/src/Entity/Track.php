<?php

namespace App\Entity;

use App\Repository\TrackRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/** Titre d'un album, avec extrait audio et paroles (écrites par l'artiste). */
#[ORM\Entity(repositoryClass: TrackRepository::class)]
class Track
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'tracks')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Album $album = null;

    #[ORM\Column]
    private int $position = 1;

    #[ORM\Column(length: 160)]
    private string $title = '';

    /** Durée en secondes */
    #[ORM\Column(nullable: true)]
    private ?int $duration = null;

    /** Extrait MP3 (chemin dans public/uploads) */
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $previewFile = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $lyrics = null;

    public function getId(): ?int { return $this->id; }
    public function getAlbum(): ?Album { return $this->album; }
    public function setAlbum(?Album $v): static { $this->album = $v; return $this; }
    public function getPosition(): int { return $this->position; }
    public function setPosition(int $v): static { $this->position = $v; return $this; }
    public function getTitle(): string { return $this->title; }
    public function setTitle(string $v): static { $this->title = $v; return $this; }
    public function getDuration(): ?int { return $this->duration; }
    public function setDuration(?int $v): static { $this->duration = $v; return $this; }
    public function getPreviewFile(): ?string { return $this->previewFile; }
    public function setPreviewFile(?string $v): static { $this->previewFile = $v; return $this; }
    public function getLyrics(): ?string { return $this->lyrics; }
    public function setLyrics(?string $v): static { $this->lyrics = $v; return $this; }

    public function getFormattedDuration(): ?string
    {
        return null === $this->duration ? null : sprintf('%d:%02d', intdiv($this->duration, 60), $this->duration % 60);
    }

    public function __toString(): string { return $this->title; }
}
