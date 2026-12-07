<?php

declare(strict_types=1);

namespace AKAWAKA\SyliusCMSPlugin\Form\Type;

use Sylius\Bundle\ResourceBundle\Form\Type\AbstractResourceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;

final class MediaTranslationType extends AbstractResourceType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('alt', TextType::class, [
            'label' => 'akawaka_cms.form.media.alt',
            'required' => false,
            'help' => 'akawaka_cms.form.media.alt_help',
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'akawaka_cms_media_translation';
    }
}
