<?php

declare(strict_types=1);

namespace AKAWAKA\SyliusCMSPlugin\Entity;

use Doctrine\ORM\Mapping as ORM;
use Sylius\Component\Core\Model\Image;
use Sylius\Component\Resource\Model\TranslatableTrait;
use Sylius\Component\Resource\Model\TranslationInterface;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
#[ORM\HasLifecycleCallbacks]
#[ORM\Table(name: 'akawaka_cms_media')]
#[ORM\Index(name: 'akawaka_cms_media_path_idx', columns: ['path'])]
class Media extends Image implements MediaInterface
{
    use TranslatableTrait {
        __construct as private initializeTranslationsCollection;
        getTranslation as private doGetTranslation;
    }

    #[ORM\Column(type: 'string', length: 255)]
    #[Assert\NotBlank(groups: ['akawaka_cms'])]
    #[Assert\Length(max: 255, groups: ['akawaka_cms'])]
    protected ?string $name = null;

    #[ORM\Column(name: 'mime_type', type: 'string', length: 100, nullable: true)]
    protected ?string $mimeType = null;

    #[ORM\Column(type: 'integer', nullable: true)]
    protected ?int $size = null;

    #[ORM\Column(type: 'integer', nullable: true)]
    protected ?int $width = null;

    #[ORM\Column(type: 'integer', nullable: true)]
    protected ?int $height = null;

    #[ORM\Column(name: 'created_at', type: 'datetime')]
    protected ?\DateTimeInterface $createdAt = null;

    public function __construct()
    {
        $this->initializeTranslationsCollection();
    }

    #[ORM\PrePersist]
    public function onPrePersist(): void
    {
        $this->createdAt ??= new \DateTime();
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    /** Alternative text in the current locale of the media (falling back to the default one). */
    public function getAlt(): ?string
    {
        return $this->getMediaTranslation()->getAlt();
    }

    public function setAlt(?string $alt): void
    {
        $this->getMediaTranslation()->setAlt($alt);
    }

    public function getMediaTranslation(?string $locale = null): MediaTranslationInterface
    {
        /** @var MediaTranslationInterface $translation */
        $translation = $this->doGetTranslation($locale);

        return $translation;
    }

    public function getMimeType(): ?string
    {
        return $this->mimeType;
    }

    public function setMimeType(?string $mimeType): void
    {
        $this->mimeType = $mimeType;
    }

    public function getSize(): ?int
    {
        return $this->size;
    }

    public function setSize(?int $size): void
    {
        $this->size = $size;
    }

    public function getWidth(): ?int
    {
        return $this->width;
    }

    public function setWidth(?int $width): void
    {
        $this->width = $width;
    }

    public function getHeight(): ?int
    {
        return $this->height;
    }

    public function setHeight(?int $height): void
    {
        $this->height = $height;
    }

    public function getCreatedAt(): ?\DateTimeInterface
    {
        return $this->createdAt;
    }

    protected function createTranslation(): TranslationInterface
    {
        return new MediaTranslation();
    }
}
