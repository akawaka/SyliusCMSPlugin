<?php

declare(strict_types=1);

namespace AKAWAKA\SyliusCMSPlugin\Form\Type;

use AKAWAKA\SyliusCMSPlugin\Media\FilterProvider;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\OptionsResolver\OptionsResolver;

/** The LiipImagine filter a media is displayed with. */
final class MediaFilterType extends AbstractType
{
    public function __construct(private readonly FilterProvider $filters)
    {
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $names = $this->filters->getNames();

        $resolver->setDefaults([
            'choices' => array_combine($names, $names),
            'choice_translation_domain' => false,
            'placeholder' => false,
            'required' => true,
            'empty_data' => $this->filters->getDefault(),
        ]);
    }

    public function getParent(): string
    {
        return ChoiceType::class;
    }

    public function getBlockPrefix(): string
    {
        return 'akawaka_cms_media_filter';
    }
}
