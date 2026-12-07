<?php

declare(strict_types=1);

namespace Tests\AKAWAKA\SyliusCMSPlugin\Unit\Renderer;

use AKAWAKA\SyliusCMSPlugin\Entity\Media;
use AKAWAKA\SyliusCMSPlugin\Media\FilterProvider;
use AKAWAKA\SyliusCMSPlugin\Media\MediaUrlResolver;
use AKAWAKA\SyliusCMSPlugin\Renderer\PageRenderer;
use AKAWAKA\SyliusCMSPlugin\Repository\MediaRepository;
use AKAWAKA\SyliusCMSPlugin\Twig\MediaExtension;
use Liip\ImagineBundle\Imagine\Cache\CacheManager;
use Liip\ImagineBundle\Imagine\Filter\FilterConfiguration;
use PHPUnit\Framework\TestCase;
use Symfony\Bridge\Twig\Extension\TranslationExtension;
use Symfony\Component\Translation\IdentityTranslator;
use Tests\AKAWAKA\SyliusCMSPlugin\Unit\BlockFactoryTrait;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;

final class PageRendererTest extends TestCase
{
    use BlockFactoryTrait;

    private PageRenderer $renderer;

    protected function setUp(): void
    {
        $loader = new FilesystemLoader();
        $loader->addPath(__DIR__ . '/../../../templates', 'AkawakaSyliusCMSPlugin');

        $twig = new Environment($loader, ['strict_variables' => true]);
        $twig->addExtension(new TranslationExtension(new IdentityTranslator()));

        $cacheManager = $this->createStub(CacheManager::class);
        $cacheManager->method('getBrowserPath')->willReturnCallback(static fn (string $path, string $filter): string => "/cache/$filter/$path");
        $filters = new FilterProvider(new FilterConfiguration(['akawaka_cms_small' => [], 'akawaka_cms_original' => []]));
        $media = new Media();
        $media->setCurrentLocale('en_US');
        $media->setFallbackLocale('en_US');
        $media->setAlt('Alt of the media');
        $repository = $this->createStub(MediaRepository::class);
        $repository->method('findOneByPath')->willReturnCallback(static fn (string $path): ?Media => 'ab/cd.jpg' === $path ? $media : null);
        $twig->addExtension(new MediaExtension(new MediaUrlResolver($cacheManager, $filters), $repository));

        $this->renderer = new PageRenderer($this->createRegistry(), $twig);
    }

    public function testItRendersNestedBlocks(): void
    {
        $html = $this->renderer->render([
            ['id' => 'cols', 'type' => 'columns', 'props' => ['columns' => 2], 'children' => [
                ['id' => 'c1', 'type' => 'column', 'children' => [['id' => 't', 'type' => 'rich_text', 'props' => ['html' => '<p>Hello</p>']]]],
                ['id' => 'c2', 'type' => 'column'],
            ]],
        ]);

        self::assertStringContainsString('data-cms-block="cols"', $html);
        self::assertStringContainsString('data-cms-block="c2"', $html);
        self::assertMatchesRegularExpression('~cms-columns.*cms-column.*<p>Hello</p>~s', $html);
    }

    public function testRichTextIsSanitized(): void
    {
        $html = $this->renderer->render([
            ['id' => 't', 'type' => 'rich_text', 'props' => ['html' => '<p onclick="x()">Hi</p><script>alert(1)</script>']],
        ]);

        self::assertStringContainsString('<p>Hi</p>', $html);
        self::assertStringNotContainsString('script', $html);
        self::assertStringNotContainsString('onclick', $html);
    }

    public function testPropsAreEscaped(): void
    {
        $html = $this->renderer->render([
            ['id' => 'i', 'type' => 'image', 'props' => ['src' => '/a.png', 'alt' => '"><script>x</script>']],
        ]);

        self::assertStringNotContainsString('<script>', $html);
    }

    public function testImagesUseTheMediaFilterOrTheLegacyUrl(): void
    {
        $html = $this->renderer->render([
            ['id' => 'm', 'type' => 'image', 'props' => ['media' => 'ab/cd.jpg', 'filter' => 'akawaka_cms_small', 'src' => '/legacy.png']],
            ['id' => 'l', 'type' => 'image', 'props' => ['src' => '/legacy.png']],
            ['id' => 'b', 'type' => 'banner', 'props' => ['media' => 'ab/cd.jpg', 'filter' => 'akawaka_cms_small']],
        ]);

        self::assertStringContainsString('src="/cache/akawaka_cms_small/ab/cd.jpg"', $html);
        self::assertStringContainsString('src="/legacy.png"', $html);
        // The URL of the background is escaped for CSS.
        self::assertStringContainsString('url(\'\2F cache\2F akawaka\5F cms\5F small\2F ab\2F cd\2E jpg\')', $html);
    }

    public function testTheAltOfTheBlockPrevailsOverTheOneOfTheMedia(): void
    {
        $alt = fn (array $props): string => $this->renderer->render([['id' => 'i', 'type' => 'image', 'props' => $props]]);

        self::assertStringContainsString('alt="Alt of the block"', $alt(['media' => 'ab/cd.jpg', 'alt' => 'Alt of the block']));
        self::assertStringContainsString('alt="Alt of the media"', $alt(['media' => 'ab/cd.jpg']));
        self::assertStringContainsString('alt=""', $alt(['media' => 'deleted.jpg']));
        self::assertStringContainsString('alt=""', $alt(['src' => '/legacy.png']));
    }

    public function testUnknownBlocksAreSkippedAndDefaultsApplied(): void
    {
        $html = $this->renderer->render([
            ['id' => 'x', 'type' => 'nope'],
            ['id' => 'b', 'type' => 'button', 'props' => ['label' => 'Go', 'url' => '/go']],
        ]);

        self::assertStringNotContainsString('nope', $html);
        self::assertStringContainsString('btn btn-primary', $html);
        self::assertStringContainsString('Go', $html);
    }

    public function testVideoEmbedsYoutube(): void
    {
        $html = $this->renderer->render([['id' => 'v', 'type' => 'video', 'props' => ['url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ']]]);

        self::assertStringContainsString('youtube-nocookie.com/embed/dQw4w9WgXcQ', $html);
    }
}
