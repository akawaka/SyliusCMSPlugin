<?php

declare(strict_types=1);

namespace AKAWAKA\SyliusCMSPlugin\Media;

use AKAWAKA\SyliusCMSPlugin\Entity\MediaInterface;
use Liip\ImagineBundle\Imagine\Cache\CacheManager;

/** A media as the JavaScript of the builder and the cropper receive it. */
final class MediaPayload
{
    public function __construct(
        private readonly CacheManager $cacheManager,
        private readonly FilterProvider $filters,
    ) {
    }

    /**
     * @return array{id: int|null, name: string|null, path: string, mimeType: string|null, width: int|null, height: int|null, thumbnail: string, original: string}
     */
    public function of(MediaInterface $media): array
    {
        $path = (string) $media->getPath();
        /** @var int|null $id */
        $id = $media->getId();

        return [
            'id' => $id,
            'name' => $media->getName(),
            'path' => $path,
            'mimeType' => $media->getMimeType(),
            'width' => $media->getWidth(),
            'height' => $media->getHeight(),
            'thumbnail' => $this->cacheManager->getBrowserPath($path, $this->filters->getAdminFilter()),
            'original' => $this->cacheManager->getBrowserPath($path, $this->filters->getDefault()),
        ];
    }
}
