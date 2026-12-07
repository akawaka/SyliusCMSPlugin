<?php

declare(strict_types=1);

namespace AKAWAKA\SyliusCMSPlugin\Controller\Admin\Media;

use AKAWAKA\SyliusCMSPlugin\Media\FilterProvider;
use AKAWAKA\SyliusCMSPlugin\Media\MediaPayload;
use AKAWAKA\SyliusCMSPlugin\Repository\MediaRepository;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

/** Medias of the library for the picker of the builder (or the one at a given path). */
final class ListController
{
    private const PAGE_SIZE = 24;

    public function __construct(
        private readonly MediaRepository $repository,
        private readonly MediaPayload $payload,
        private readonly FilterProvider $filters,
    ) {
    }

    public function __invoke(Request $request): JsonResponse
    {
        $path = $request->query->getString('path');
        if ('' !== $path) {
            $media = $this->repository->findOneByPath($path);

            return new JsonResponse([
                'items' => null === $media ? [] : [$this->payload->of($media)],
                'hasMore' => false,
                'filters' => $this->filters->getNames(),
            ]);
        }

        $page = max(1, $request->query->getInt('page', 1));
        $medias = $this->repository->search($request->query->getString('q'), ($page - 1) * self::PAGE_SIZE, self::PAGE_SIZE + 1);

        return new JsonResponse([
            'items' => array_map($this->payload->of(...), \array_slice($medias, 0, self::PAGE_SIZE)),
            'hasMore' => \count($medias) > self::PAGE_SIZE,
            'filters' => $this->filters->getNames(),
        ]);
    }
}
