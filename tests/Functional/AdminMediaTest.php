<?php

declare(strict_types=1);

namespace Tests\AKAWAKA\SyliusCMSPlugin\Functional;

use AKAWAKA\SyliusCMSPlugin\Entity\Media;
use Sylius\Component\Locale\Model\Locale;
use Symfony\Component\HttpFoundation\File\UploadedFile;

final class AdminMediaTest extends FunctionalTestCase
{
    public function testAnonymousUsersCannotUseTheMediaEndpoints(): void
    {
        $this->client->request('GET', '/admin/cms/media-library/list');
        self::assertResponseRedirects();

        $this->client->request('POST', '/admin/cms/media-library/upload');
        self::assertResponseRedirects();
    }

    public function testAnImageIsUploadedAndListed(): void
    {
        $this->logInAsAdministrator();

        $media = $this->upload('upload', 120, 80);

        self::assertResponseStatusCodeSame(201);
        self::assertSame(120, $media['width']);
        self::assertSame(80, $media['height']);
        self::assertSame('image/png', $media['mimeType']);
        self::assertNotSame('', $media['path']);
        self::assertStringContainsString('akawaka_cms_thumbnail', $media['thumbnail']);

        $this->client->request('GET', '/admin/cms/media-library/list', ['q' => self::CODE_PREFIX . 'upload']);
        $list = json_decode((string) $this->client->getResponse()->getContent(), true);
        self::assertIsArray($list);
        self::assertSame([$media['path']], array_column($list['items'], 'path'));
        self::assertNotContains('akawaka_cms_thumbnail', $list['filters']);
        self::assertContains('akawaka_cms_medium', $list['filters']);

        $this->client->request('GET', '/admin/cms/media-library/list', ['path' => $media['path']]);
        $byPath = json_decode((string) $this->client->getResponse()->getContent(), true);
        self::assertIsArray($byPath);
        self::assertSame($media['id'], $byPath['items'][0]['id']);
    }

    public function testTheUploadRejectsAMissingCsrfToken(): void
    {
        $this->logInAsAdministrator();

        $this->client->request('POST', '/admin/cms/media-library/upload', files: ['file' => $this->image(10, 10)]);

        self::assertResponseStatusCodeSame(403);
    }

    public function testTheUploadRejectsAFileThatIsNotAnImage(): void
    {
        $this->logInAsAdministrator();
        $path = tempnam(sys_get_temp_dir(), 'cms');
        file_put_contents((string) $path, 'not an image');

        $this->client->request(
            'POST',
            '/admin/cms/media-library/upload',
            files: ['file' => new UploadedFile((string) $path, 'note.png', 'image/png', null, true)],
            server: ['HTTP_X_CSRF_TOKEN' => $this->csrfToken()],
        );

        self::assertResponseStatusCodeSame(422);
    }

    public function testTheLibraryScreensAreRendered(): void
    {
        $this->logInAsAdministrator();
        $media = $this->upload('screens', 64, 64);

        $this->client->request('GET', '/admin/cms/media/');
        self::assertResponseIsSuccessful();
        self::assertSelectorExists('img[src*="akawaka_cms_thumbnail"]');

        $this->client->request('GET', '/admin/cms/media/' . $media['id'] . '/edit');
        self::assertResponseIsSuccessful();
        self::assertSelectorExists('[data-controller="akawaka-cms-media-cropper"]');

        $this->client->request('GET', '/admin/cms/media/new');
        self::assertResponseIsSuccessful();
    }

    public function testTheBlockSettingsFormOffersTheMediaPickerAndTheFilters(): void
    {
        $this->logInAsAdministrator();

        $crawler = $this->client->request('GET', '/admin/cms/blocks/image/form');

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('[data-controller="akawaka-cms-media-picker"] input[name="props[media]"]');
        $options = $crawler->filter('select[name="props[filter]"] option')->each(static fn ($option): string => (string) $option->attr('value'));
        self::assertContains('akawaka_cms_small', $options);
        self::assertNotContains('akawaka_cms_thumbnail', $options);
    }

    public function testTheMediaPickerThemeKeepsTheAdminFormStyles(): void
    {
        $this->logInAsAdministrator();

        $this->client->request('GET', '/admin/cms/blocks/image/form');

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('input.form-control[name="props[alt]"]');
        self::assertSelectorExists('select.form-select[name="props[filter]"]');
    }

    public function testAnImageBlockIsRenderedWithItsFilterAndKeepsLegacyUrls(): void
    {
        $this->logInAsAdministrator();
        $media = $this->upload('shop', 200, 100);

        $this->createPage('media', 'functional-media', blocks: [
            ['id' => 'm1', 'type' => 'image', 'props' => ['media' => $media['path'], 'filter' => 'akawaka_cms_small', 'alt' => 'From the library']],
            ['id' => 'm2', 'type' => 'image', 'props' => ['src' => 'https://example.com/legacy.jpg', 'alt' => 'Legacy']],
            ['id' => 'm3', 'type' => 'image', 'props' => ['media' => $media['path'], 'filter' => 'unknown_filter', 'alt' => 'Unknown filter']],
        ]);

        $crawler = $this->client->request('GET', '/en_US/pages/functional-media');

        self::assertResponseIsSuccessful();
        self::assertStringContainsString('/media/cache/resolve/akawaka_cms_small/' . $media['path'], (string) $crawler->filter('[data-cms-block="m1"] img')->attr('src'));
        self::assertSame('https://example.com/legacy.jpg', $crawler->filter('[data-cms-block="m2"] img')->attr('src'));
        self::assertStringContainsString('/media/cache/resolve/akawaka_cms_original/', (string) $crawler->filter('[data-cms-block="m3"] img')->attr('src'));
    }

    public function testTheAltIsTranslatedAndKeptByACroppedCopy(): void
    {
        $this->logInAsAdministrator();
        $media = $this->upload('alt', 50, 50);

        $crawler = $this->client->request('GET', '/admin/cms/media/' . $media['id'] . '/edit');
        $form = $crawler->filter('form[name="akawaka_cms_media"]')->form();
        $form['akawaka_cms_media[translations][en_US][alt]'] = 'A red bike';
        $form['akawaka_cms_media[translations][fr_FR][alt]'] = 'Un vélo rouge';
        $this->client->submit($form);
        self::assertResponseRedirects();

        $copy = $this->upload('alt_crop', 20, 20, $media['id']);

        $this->entityManager()->clear();
        foreach ([$media['id'], $copy['id']] as $id) {
            $entity = $this->entityManager()->find(Media::class, $id);
            self::assertInstanceOf(Media::class, $entity);
            self::assertCount(2, $entity->getTranslations());
            self::assertSame('A red bike', $entity->getMediaTranslation('en_US')->getAlt());
            self::assertSame('Un vélo rouge', $entity->getMediaTranslation('fr_FR')->getAlt());
        }

        $blocks = [['id' => 'a1', 'type' => 'image', 'props' => ['media' => $copy['path']]]];
        $this->createPage('alt_en', 'functional-alt-en', blocks: $blocks);
        $this->createPage('alt_fr', 'functional-alt-fr', blocks: $blocks, locale: 'fr_FR');

        $crawler = $this->client->request('GET', '/en_US/pages/functional-alt-en');
        self::assertSame('A red bike', $crawler->filter('[data-cms-block="a1"] img')->attr('alt'));
        // The channel of the fixtures only serves en_US: add French for the time of the request.
        $this->toggleFrenchOnTheChannel(true);

        try {
            $crawler = $this->client->request('GET', '/fr_FR/pages/functional-alt-fr');
            self::assertSame('Un vélo rouge', $crawler->filter('[data-cms-block="a1"] img')->attr('alt'));
        } finally {
            $this->toggleFrenchOnTheChannel(false);
        }

        // The grid searches the alternative text of the admin's language.
        $this->client->request('GET', '/admin/cms/media/', ['criteria' => ['search' => ['value' => 'red bike']]]);
        self::assertResponseIsSuccessful();
        self::assertSelectorExists('img[alt="A red bike"]');
    }

    private function toggleFrenchOnTheChannel(bool $enabled): void
    {
        $this->entityManager()->clear();
        $french = $this->entityManager()->getRepository(Locale::class)->findOneBy(['code' => 'fr_FR']);
        self::assertInstanceOf(Locale::class, $french);

        $channel = $this->channel();
        $enabled ? $channel->addLocale($french) : $channel->removeLocale($french);
        $this->entityManager()->flush();
    }

    /** @return array{id: int, path: string, width: int, height: int, mimeType: string, thumbnail: string} */
    private function upload(string $name, int $width, int $height, ?int $source = null): array
    {
        $this->client->request(
            'POST',
            '/admin/cms/media-library/upload',
            ['name' => self::CODE_PREFIX . $name] + (null === $source ? [] : ['source' => $source]),
            ['file' => $this->image($width, $height)],
            ['HTTP_X_CSRF_TOKEN' => $this->csrfToken()],
        );

        $data = json_decode((string) $this->client->getResponse()->getContent(), true);
        self::assertIsArray($data);

        return $data;
    }

    private function image(int $width, int $height): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'cms');
        $image = imagecreatetruecolor($width, $height);
        \assert(false !== $image);
        imagepng($image, (string) $path);

        return new UploadedFile((string) $path, 'photo.png', 'image/png', null, true);
    }

    /** The token is rendered in the media picker of the block settings, as the real front-end gets it. */
    private function csrfToken(): string
    {
        $crawler = $this->client->request('GET', '/admin/cms/blocks/image/form');
        self::assertResponseIsSuccessful();

        return (string) $crawler->filter('[data-akawaka-cms-media-picker-csrf-value]')->attr('data-akawaka-cms-media-picker-csrf-value');
    }
}
