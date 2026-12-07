<?php

declare(strict_types=1);

namespace AKAWAKA\SyliusCMSPlugin\Entity;

use Sylius\Component\Resource\Model\ResourceInterface;
use Sylius\Component\Resource\Model\TranslationInterface;

interface MediaTranslationInterface extends ResourceInterface, TranslationInterface
{
    public function getAlt(): ?string;

    public function setAlt(?string $alt): void;
}
