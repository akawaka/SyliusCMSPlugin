<?php

declare(strict_types=1);

namespace Tests\AKAWAKA\SyliusCMSPlugin\Unit\Media;

use AKAWAKA\SyliusCMSPlugin\Media\FilterProvider;
use Liip\ImagineBundle\Imagine\Filter\FilterConfiguration;
use PHPUnit\Framework\TestCase;

final class FilterProviderTest extends TestCase
{
    public function testAllFilterSetsAreOfferedExceptTheAdminThumbnail(): void
    {
        $provider = new FilterProvider($this->configuration());

        self::assertSame(['akawaka_cms_large', 'akawaka_cms_small', 'project_hero'], $provider->getNames());
        self::assertTrue($provider->isAllowed('project_hero'));
        self::assertFalse($provider->isAllowed('akawaka_cms_thumbnail'));
        self::assertFalse($provider->isAllowed(null));
    }

    public function testTheChoiceCanBeRestricted(): void
    {
        $provider = new FilterProvider($this->configuration(), ['akawaka_cms_small', 'unknown']);

        self::assertSame(['akawaka_cms_small'], $provider->getNames());
        self::assertFalse($provider->isAllowed('project_hero'));
    }

    private function configuration(): FilterConfiguration
    {
        return new FilterConfiguration([
            'project_hero' => [], 'akawaka_cms_thumbnail' => [], 'akawaka_cms_small' => [], 'akawaka_cms_large' => [],
        ]);
    }
}
