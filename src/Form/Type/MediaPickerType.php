<?php

declare(strict_types=1);

namespace AKAWAKA\SyliusCMSPlugin\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;

/** Holds the path of a media of the library, chosen with the media picker of the builder. */
final class MediaPickerType extends AbstractType
{
    public function getParent(): string
    {
        return HiddenType::class;
    }

    public function getBlockPrefix(): string
    {
        return 'akawaka_cms_media_picker';
    }
}
