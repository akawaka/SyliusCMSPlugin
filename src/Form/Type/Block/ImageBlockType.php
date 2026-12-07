<?php

declare(strict_types=1);

namespace AKAWAKA\SyliusCMSPlugin\Form\Type\Block;

use AKAWAKA\SyliusCMSPlugin\Form\Type\MediaFilterType;
use AKAWAKA\SyliusCMSPlugin\Form\Type\MediaPickerType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\Callback;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

final class ImageBlockType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('media', MediaPickerType::class, ['label' => 'akawaka_cms.block.image.media', 'required' => false])
            ->add('filter', MediaFilterType::class, ['label' => 'akawaka_cms.block.image.filter'])
            ->add('src', TextType::class, [
                'label' => 'akawaka_cms.block.image.src',
                'help' => 'akawaka_cms.block.image.src_help',
                'required' => false,
            ])
            ->add('alt', TextType::class, [
                'label' => 'akawaka_cms.block.image.alt',
                'help' => 'akawaka_cms.block.image.alt_help',
                'required' => false,
            ])
            ->add('link', TextType::class, ['label' => 'akawaka_cms.block.image.link', 'required' => false])
        ;
    }

    public function configureOptions(\Symfony\Component\OptionsResolver\OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'constraints' => [
                new Callback(static function (mixed $data, ExecutionContextInterface $context): void {
                    if (!\is_array($data) || '' === trim((string) ($data['media'] ?? '')) && '' === trim((string) ($data['src'] ?? ''))) {
                        $context->buildViolation('akawaka_cms.block.image.media_or_src')->atPath('[media]')->addViolation();
                    }
                }),
            ],
        ]);
    }
}
