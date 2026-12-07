<?php

declare(strict_types=1);

namespace AKAWAKA\SyliusCMSPlugin\EventListener;

use AKAWAKA\SyliusCMSPlugin\Entity\MediaInterface;
use AKAWAKA\SyliusCMSPlugin\Media\MediaProcessor;
use Symfony\Component\EventDispatcher\GenericEvent;
use Webmozart\Assert\Assert;

/** Stores the file submitted through the admin media form. */
final class MediaUploadListener
{
    public function __construct(private readonly MediaProcessor $processor)
    {
    }

    public function __invoke(GenericEvent $event): void
    {
        $media = $event->getSubject();
        Assert::isInstanceOf($media, MediaInterface::class);

        $this->processor->process($media);
    }
}
