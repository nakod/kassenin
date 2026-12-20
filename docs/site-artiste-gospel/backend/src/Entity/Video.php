<?php

namespace App\Entity;

use App\Enum\VideoCategory;
use App\Repository\VideoRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/** Vidéo YouTube : clip, live, coulisses, témoignage. */
#[ORM\Entity(repositoryClass: VideoRepository::class)]
class Video
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 160)]
    private string $title = '';

    /** Identifiant YouTube, ex. "dQw4w9WgXcQ" */
    #[ORM\Column(length: 32)]
    private string $youtubeId = '';

    #[ORM\Column(enumType: VideoCategory::class)]
    private VideoCategory $category = VideoCategory::Clip;

    #[ORM\Column]
    private bool $featured = false;

    #[ORM\Column(type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $publishedAt = null;

    #[ORM\Column]
    private int $position = 0;

    public function getId(): ?int { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function setTitle(string $v): static { $this->title = $v; return $this; }
    public function getYoutubeId(): string { return $this->youtubeId; }
    public function setYoutubeId(string $v): static { $this->youtubeId = $v; return $this; }
    public function getCategory(): VideoCategory { return $this->category; }
    public function setCategory(VideoCategory $v): static { $this->category = $v; return $this; }
    public function isFeatured(): bool { return $this->featured; }
    public function setFeatured(bool $v): static { $this->featured = $v; return $this; }
    public function getPublishedAt(): ?\DateTimeImmutable { return $this->publishedAt; }
    public function setPublishedAt(?\DateTimeImmutable $v): static { $this->publishedAt = $v; return $this; }
    public function getPosition(): int { return $this->position; }
    public function setPosition(int $v): static { $this->position = $v; return $this; }

    public function getThumbnailUrl(): string { return sprintf('https://i.ytimg.com/vi/%s/hqdefault.jpg', $this->youtubeId); }
    public function getEmbedUrl(): string { return sprintf('https://www.youtube-nocookie.com/embed/%s', $this->youtubeId); }

    public function __toString(): string { return $this->title; }
}
