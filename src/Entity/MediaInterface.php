<?php

declare(strict_types=1);

namespace AKAWAKA\SyliusCMSPlugin\Entity;

use Sylius\Component\Core\Model\ImageInterface;
use Sylius\Component\Resource\Model\TranslatableInterface;

interface MediaInterface extends ImageInterface, TranslatableInterface
{
    public function getName(): ?string;

    public function setName(?string $name): void;

    public function getAlt(): ?string;

    public function setAlt(?string $alt): void;

    public function getMediaTranslation(?string $locale = null): MediaTranslationInterface;

    public function getMimeType(): ?string;

    public function setMimeType(?string $mimeType): void;

    public function getSize(): ?int;

    public function setSize(?int $size): void;

    public function getWidth(): ?int;

    public function setWidth(?int $width): void;

    public function getHeight(): ?int;

    public function setHeight(?int $height): void;

    public function getCreatedAt(): ?\DateTimeInterface;
}
