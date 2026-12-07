<?php

declare(strict_types=1);

namespace AKAWAKA\SyliusCMSPlugin\Media;

use Liip\ImagineBundle\Imagine\Filter\FilterConfiguration;

/** The LiipImagine filter sets a media can be displayed with in the builder. */
final class FilterProvider
{
    /** Filter used by the admin to display thumbnails, not meant for the storefront. */
    private const ADMIN_FILTER = 'akawaka_cms_thumbnail';

    private const DEFAULT_FILTER = 'akawaka_cms_original';

    /** @param list<string> $allowedFilters restricts the choices when not empty */
    public function __construct(
        private readonly FilterConfiguration $filterConfiguration,
        private readonly array $allowedFilters = [],
    ) {
    }

    /** @return list<string> */
    public function getNames(): array
    {
        $names = array_keys($this->filterConfiguration->all());

        $names = array_values(array_filter(
            $names,
            fn (string $name): bool => self::ADMIN_FILTER !== $name &&
                ([] === $this->allowedFilters || \in_array($name, $this->allowedFilters, true)),
        ));
        sort($names);

        return $names;
    }

    public function isAllowed(?string $filter): bool
    {
        return null !== $filter && \in_array($filter, $this->getNames(), true);
    }

    /** The filter to use when the block does not (or no longer validly) name one. */
    public function getDefault(): string
    {
        return self::DEFAULT_FILTER;
    }

    public function getAdminFilter(): string
    {
        return self::ADMIN_FILTER;
    }
}
