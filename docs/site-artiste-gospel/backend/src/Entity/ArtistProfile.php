<?php

namespace App\Entity;

use App\Repository\ArtistProfileRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Fiche unique de l'artiste : textes du site, images principales, contacts.
 * Une seule ligne en base, modifiée depuis le back-office.
 */
#[ORM\Entity(repositoryClass: ArtistProfileRepository::class)]
class ArtistProfile
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 120)]
    private string $name = '';

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $tagline = null;

    #[ORM\Column(length: 160, nullable: true)]
    private ?string $bioTitle = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $shortBio = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $longBio = null;

    #[ORM\Column(length: 120, nullable: true)]
    private ?string $origin = null;

    #[ORM\Column(nullable: true)]
    private ?int $debutYear = null;

    #[ORM\Column(length: 160, nullable: true)]
    private ?string $languages = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $quote = null;

    #[ORM\Column(length: 120, nullable: true)]
    private ?string $quoteReference = null;

    /** Chemins relatifs à public/uploads */
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $heroImage = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $portraitImage = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $bandImage = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $pressKitFile = null;

    #[ORM\Column(length: 180, nullable: true)]
    private ?string $bookingEmail = null;

    #[ORM\Column(length: 40, nullable: true)]
    private ?string $phone = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $instagramUrl = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $facebookUrl = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $youtubeUrl = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $tiktokUrl = null;

    #[ORM\Column(length: 7)]
    private string $accentColor = '#E3A93C';

    public function getId(): ?int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function setName(string $v): static { $this->name = $v; return $this; }
    public function getTagline(): ?string { return $this->tagline; }
    public function setTagline(?string $v): static { $this->tagline = $v; return $this; }
    public function getBioTitle(): ?string { return $this->bioTitle; }
    public function setBioTitle(?string $v): static { $this->bioTitle = $v; return $this; }
    public function getShortBio(): ?string { return $this->shortBio; }
    public function setShortBio(?string $v): static { $this->shortBio = $v; return $this; }
    public function getLongBio(): ?string { return $this->longBio; }
    public function setLongBio(?string $v): static { $this->longBio = $v; return $this; }
    public function getOrigin(): ?string { return $this->origin; }
    public function setOrigin(?string $v): static { $this->origin = $v; return $this; }
    public function getDebutYear(): ?int { return $this->debutYear; }
    public function setDebutYear(?int $v): static { $this->debutYear = $v; return $this; }
    public function getLanguages(): ?string { return $this->languages; }
    public function setLanguages(?string $v): static { $this->languages = $v; return $this; }
    public function getQuote(): ?string { return $this->quote; }
    public function setQuote(?string $v): static { $this->quote = $v; return $this; }
    public function getQuoteReference(): ?string { return $this->quoteReference; }
    public function setQuoteReference(?string $v): static { $this->quoteReference = $v; return $this; }
    public function getHeroImage(): ?string { return $this->heroImage; }
    public function setHeroImage(?string $v): static { $this->heroImage = $v; return $this; }
    public function getPortraitImage(): ?string { return $this->portraitImage; }
    public function setPortraitImage(?string $v): static { $this->portraitImage = $v; return $this; }
    public function getBandImage(): ?string { return $this->bandImage; }
    public function setBandImage(?string $v): static { $this->bandImage = $v; return $this; }
    public function getPressKitFile(): ?string { return $this->pressKitFile; }
    public function setPressKitFile(?string $v): static { $this->pressKitFile = $v; return $this; }
    public function getBookingEmail(): ?string { return $this->bookingEmail; }
    public function setBookingEmail(?string $v): static { $this->bookingEmail = $v; return $this; }
    public function getPhone(): ?string { return $this->phone; }
    public function setPhone(?string $v): static { $this->phone = $v; return $this; }
    public function getInstagramUrl(): ?string { return $this->instagramUrl; }
    public function setInstagramUrl(?string $v): static { $this->instagramUrl = $v; return $this; }
    public function getFacebookUrl(): ?string { return $this->facebookUrl; }
    public function setFacebookUrl(?string $v): static { $this->facebookUrl = $v; return $this; }
    public function getYoutubeUrl(): ?string { return $this->youtubeUrl; }
    public function setYoutubeUrl(?string $v): static { $this->youtubeUrl = $v; return $this; }
    public function getTiktokUrl(): ?string { return $this->tiktokUrl; }
    public function setTiktokUrl(?string $v): static { $this->tiktokUrl = $v; return $this; }
    public function getAccentColor(): string { return $this->accentColor; }
    public function setAccentColor(string $v): static { $this->accentColor = $v; return $this; }

    public function __toString(): string { return $this->name; }
}
