<?php

declare(strict_types=1);

namespace AKAWAKA\SyliusCMSPlugin\Twig;

use AKAWAKA\SyliusCMSPlugin\Media\MediaUrlResolver;
use AKAWAKA\SyliusCMSPlugin\Repository\MediaRepository;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

final class MediaExtension extends AbstractExtension
{
    public function __construct(
        private readonly MediaUrlResolver $resolver,
        private readonly MediaRepository $repository,
    ) {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('akawaka_cms_media_url', $this->resolver->resolve(...)),
            new TwigFunction('akawaka_cms_media_alt', $this->alt(...)),
        ];
    }

    /** Alternative text of the media in the visited language, empty when it has none (or no longer exists). */
    public function alt(?string $path): string
    {
        if (null === $path || '' === $path) {
            return '';
        }

        return $this->repository->findOneByPath($path)?->getAlt() ?? '';
    }
}
