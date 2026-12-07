<?php

declare(strict_types=1);

namespace AKAWAKA\SyliusCMSPlugin\Form\Type;

use AKAWAKA\SyliusCMSPlugin\Entity\MediaInterface;
use AKAWAKA\SyliusCMSPlugin\Entity\MediaTranslationInterface;
use Sylius\Bundle\ResourceBundle\Form\Type\AbstractResourceType;
use Sylius\Bundle\ResourceBundle\Form\Type\ResourceTranslationsType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\Validator\Constraints\Image;
use Symfony\Component\Validator\Constraints\NotBlank;

final class MediaType extends AbstractResourceType
{
    /**
     * @param list<string> $validationGroups
     * @param non-empty-list<non-empty-string> $mimeTypes
     * @param int<1, max>                      $maxSize
     */
    public function __construct(
        string $dataClass,
        array $validationGroups,
        private readonly array $mimeTypes,
        private readonly int $maxSize,
    ) {
        parent::__construct($dataClass, $validationGroups);
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        /** @var MediaInterface|null $media */
        $media = $builder->getData();
        $isNew = null === $media || null === $media->getId();

        $fileConstraints = [new Image(maxSize: $this->maxSize, mimeTypes: $this->mimeTypes, groups: ['akawaka_cms'])];
        if ($isNew) {
            $fileConstraints[] = new NotBlank(groups: ['akawaka_cms']);
        }

        $builder
            ->add('file', FileType::class, [
                'label' => 'akawaka_cms.form.media.file',
                'required' => $isNew,
                'constraints' => $fileConstraints,
                'attr' => ['accept' => implode(',', $this->mimeTypes)],
            ])
            ->add('name', TextType::class, [
                'label' => 'akawaka_cms.form.media.name',
                'required' => false,
                'help' => 'akawaka_cms.form.media.name_help',
            ])
            ->add('translations', ResourceTranslationsType::class, [
                'entry_type' => MediaTranslationType::class,
                'label' => 'sylius.form.translations',
            ])
        ;

        // Locales left untouched in the form must not create empty translations.
        $builder->addEventListener(FormEvents::SUBMIT, static function (FormEvent $event): void {
            $media = $event->getData();
            if (!$media instanceof MediaInterface) {
                return;
            }

            /** @var MediaTranslationInterface $translation */
            foreach ($media->getTranslations() as $translation) {
                if (null === $translation->getAlt()) {
                    $media->removeTranslation($translation);
                }
            }
        });
    }

    public function getBlockPrefix(): string
    {
        return 'akawaka_cms_media';
    }
}
