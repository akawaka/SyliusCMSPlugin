<?php

declare(strict_types=1);

namespace AKAWAKA\SyliusCMSPlugin\Repository;

use AKAWAKA\SyliusCMSPlugin\Entity\MediaInterface;
use Doctrine\ORM\QueryBuilder;
use Sylius\Bundle\ResourceBundle\Doctrine\ORM\EntityRepository;

class MediaRepository extends EntityRepository
{
    public function createListQueryBuilder(string $locale): QueryBuilder
    {
        return $this->createQueryBuilder('o')
            ->addSelect('translation')
            ->leftJoin('o.translations', 'translation', 'WITH', 'translation.locale = :locale')
            ->setParameter('locale', $locale)
        ;
    }

    /**
     * Medias (newest first), optionally filtered on the name.
     *
     * @return list<MediaInterface>
     */
    public function search(?string $term, int $offset = 0, int $limit = 24): array
    {
        $queryBuilder = $this->createQueryBuilder('o')
            ->orderBy('o.id', 'DESC')
            ->setFirstResult(max(0, $offset))
            ->setMaxResults($limit)
        ;

        if (null !== $term && '' !== $term) {
            $queryBuilder
                ->andWhere('o.name LIKE :term')
                ->setParameter('term', '%' . addcslashes($term, '%_\\') . '%')
            ;
        }

        /** @var list<MediaInterface> $medias */
        $medias = $queryBuilder->getQuery()->getResult();

        return $medias;
    }

    public function findOneByPath(string $path): ?MediaInterface
    {
        $media = $this->findOneBy(['path' => $path]);

        return $media instanceof MediaInterface ? $media : null;
    }
}
