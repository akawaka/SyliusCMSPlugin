<?php

declare(strict_types=1);

namespace Tests\AKAWAKA\SyliusCMSPlugin\Unit\Media;

use AKAWAKA\SyliusCMSPlugin\Media\FilterProvider;
use AKAWAKA\SyliusCMSPlugin\Media\MediaUrlResolver;
use Liip\ImagineBundle\Imagine\Cache\CacheManager;
use Liip\ImagineBundle\Imagine\Filter\FilterConfiguration;
use PHPUnit\Framework\TestCase;

final class MediaUrlResolverTest extends TestCase
{
    public function testAMediaIsResolvedWithItsFilter(): void
    {
        self::assertSame('/resolved/akawaka_cms_small/ab/cd.jpg', $this->resolver()->resolve('ab/cd.jpg', 'akawaka_cms_small'));
    }

    public function testAnUnknownOrMissingFilterFallsBackToTheDefaultOne(): void
    {
        self::assertSame('/resolved/akawaka_cms_original/ab/cd.jpg', $this->resolver()->resolve('ab/cd.jpg', 'nope'));
        self::assertSame('/resolved/akawaka_cms_original/ab/cd.jpg', $this->resolver()->resolve('ab/cd.jpg', null));
        self::assertSame('/resolved/akawaka_cms_original/ab/cd.jpg', $this->resolver()->resolve('ab/cd.jpg', ''));
    }

    public function testTheAdminFilterCannotBeUsedOnTheStorefront(): void
    {
        self::assertSame('/resolved/akawaka_cms_original/ab/cd.jpg', $this->resolver()->resolve('ab/cd.jpg', 'akawaka_cms_thumbnail'));
    }

    public function testWithoutMediaTheLegacyUrlIsUsed(): void
    {
        self::assertSame('https://example.com/a.jpg', $this->resolver()->resolve('', 'akawaka_cms_small', 'https://example.com/a.jpg'));
        self::assertSame('https://example.com/a.jpg', $this->resolver()->resolve(null, null, 'https://example.com/a.jpg'));
        self::assertSame('', $this->resolver()->resolve(null));
    }

    private function resolver(): MediaUrlResolver
    {
        $cacheManager = $this->createStub(CacheManager::class);
        $cacheManager->method('getBrowserPath')->willReturnCallback(
            static fn (string $path, string $filter): string => sprintf('/resolved/%s/%s', $filter, $path),
        );

        return new MediaUrlResolver($cacheManager, new FilterProvider(new FilterConfiguration([
            'akawaka_cms_thumbnail' => [], 'akawaka_cms_small' => [], 'akawaka_cms_original' => [],
        ])));
    }
}
