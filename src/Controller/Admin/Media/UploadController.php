<?php

declare(strict_types=1);

namespace AKAWAKA\SyliusCMSPlugin\Controller\Admin\Media;

use AKAWAKA\SyliusCMSPlugin\Entity\MediaInterface;
use AKAWAKA\SyliusCMSPlugin\Entity\MediaTranslationInterface;
use AKAWAKA\SyliusCMSPlugin\Media\MediaPayload;
use AKAWAKA\SyliusCMSPlugin\Media\MediaProcessor;
use AKAWAKA\SyliusCMSPlugin\Repository\MediaRepository;
use Doctrine\ORM\EntityManagerInterface;
use Sylius\Resource\Factory\FactoryInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Csrf\CsrfToken;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;
use Symfony\Component\Validator\Constraints\Image;
use Symfony\Component\Validator\Validator\ValidatorInterface;

/** Adds a file to the library: a new upload, or a cropped copy sent by the cropper. */
final class UploadController
{
    private const CSRF_TOKEN_ID = 'akawaka_cms_media';

    /**
     * @param FactoryInterface<MediaInterface> $mediaFactory
     * @param FactoryInterface<MediaTranslationInterface> $mediaTranslationFactory
     * @param non-empty-list<non-empty-string> $mimeTypes
     * @param int<1, max>                      $maxSize
     */
    public function __construct(
        private readonly FactoryInterface $mediaFactory,
        private readonly FactoryInterface $mediaTranslationFactory,
        private readonly MediaProcessor $processor,
        private readonly EntityManagerInterface $entityManager,
        private readonly ValidatorInterface $validator,
        private readonly CsrfTokenManagerInterface $csrfTokenManager,
        private readonly MediaPayload $payload,
        private readonly MediaRepository $repository,
        private readonly array $mimeTypes,
        private readonly int $maxSize,
    ) {
    }

    public function __invoke(Request $request): JsonResponse
    {
        if (!$this->csrfTokenManager->isTokenValid(new CsrfToken(self::CSRF_TOKEN_ID, (string) $request->headers->get('X-CSRF-TOKEN')))) {
            return new JsonResponse(['error' => 'Invalid CSRF token.'], Response::HTTP_FORBIDDEN);
        }

        $file = $request->files->get('file');
        if (!$file instanceof UploadedFile) {
            return new JsonResponse(['error' => 'No file received.'], Response::HTTP_BAD_REQUEST);
        }

        $violations = $this->validator->validate($file, new Image(maxSize: $this->maxSize, mimeTypes: $this->mimeTypes));
        if (\count($violations) > 0) {
            return new JsonResponse(['error' => $violations->get(0)->getMessage()], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $media = $this->mediaFactory->createNew();
        $media->setFile($file);
        $name = trim($request->request->getString('name'));
        $media->setName('' !== $name ? mb_substr($name, 0, 255) : null);
        $this->copyTranslations($request->request->getInt('source'), $media);

        $this->processor->process($media);
        $this->entityManager->persist($media);
        $this->entityManager->flush();

        return new JsonResponse($this->payload->of($media), Response::HTTP_CREATED);
    }

    /** A cropped copy keeps the alternative texts of the media it comes from, in every language. */
    private function copyTranslations(int $sourceId, MediaInterface $media): void
    {
        $source = $sourceId > 0 ? $this->repository->find($sourceId) : null;
        if (!$source instanceof MediaInterface) {
            return;
        }

        /** @var MediaTranslationInterface $translation */
        foreach ($source->getTranslations() as $translation) {
            $copy = $this->mediaTranslationFactory->createNew();
            $copy->setLocale($translation->getLocale());
            $copy->setAlt($translation->getAlt());
            $media->addTranslation($copy);
        }
    }
}
