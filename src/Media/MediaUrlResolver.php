<?php

declare(strict_types=1);

namespace AKAWAKA\SyliusCMSPlugin\Media;

use Liip\ImagineBundle\Imagine\Cache\CacheManager;

/** Turns what a block stores (a media path and a filter, or a legacy URL) into the URL of the image to display. */
final class MediaUrlResolver
{
    public function __construct(
        private readonly CacheManager $cacheManager,
        private readonly FilterProvider $filters,
    ) {
    }

    /**
     * @param string|null $media    path of the media in the library
     * @param string|null $filter   LiipImagine filter set
     * @param string|null $fallback plain URL used when no media is chosen (images set before the media library)
     */
    public function resolve(?string $media, ?string $filter = null, ?string $fallback = null): string
    {
        if (null === $media || '' === $media) {
            return $fallback ?? '';
        }

        $filter = $this->filters->isAllowed($filter) ? $filter : $this->filters->getDefault();

        return $this->cacheManager->getBrowserPath($media, (string) $filter);
    }
}
