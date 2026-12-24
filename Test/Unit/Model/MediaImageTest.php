<?php

declare(strict_types=1);

namespace UpturnStudio\Widgets\Test\Unit\Model;

use Magento\Framework\Filesystem;
use Magento\Framework\Filesystem\Directory\ReadInterface;
use Magento\Store\Model\Store;
use Magento\Store\Model\StoreManagerInterface;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use UpturnStudio\Widgets\Model\MediaImage;

#[CoversClass(MediaImage::class)]
class MediaImageTest extends TestCase
{
    /** A 1x1 GIF. */
    private const GIF = 'R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7';

    /**
     * @return array<string, array{string, string}>
     */
    public static function values(): array
    {
        return [
            'chooser value' => ['/media/wysiwyg/a.webp', 'wysiwyg/a.webp'],
            'pub in the URL' => ['/pub/media/wysiwyg/a.webp', 'wysiwyg/a.webp'],
            'full URL' => ['https://example.test/media/wysiwyg/a.webp', 'wysiwyg/a.webp'],
            'already relative' => [' wysiwyg/a.webp ', 'wysiwyg/a.webp'],
            'media folder inside' => ['/media/wysiwyg/media/a.webp', 'wysiwyg/media/a.webp'],
            'dots in a file name' => ['/media/wysiwyg/logo..v2.png', 'wysiwyg/logo..v2.png'],
            'path traversal' => ['/media/../app/etc/env.php', ''],
            'directive' => ['{{media url="wysiwyg/a.webp"}}', ''],
            'empty' => ['', ''],
        ];
    }

    #[DataProvider('values')]
    public function testGetRelativePath(string $value, string $expected): void
    {
        $this->assertSame($expected, $this->create(false, '')->getRelativePath($value));
    }

    public function testGivesTheUrlAndTheSizeOfTheFile(): void
    {
        // phpcs:ignore Magento2.Functions.DiscouragedFunction -- fixture image
        $image = $this->create(true, (string) base64_decode(self::GIF));

        $this->assertSame(
            ['url' => 'https://example.test/media/wysiwyg/my%20logo.gif', 'width' => 1, 'height' => 1],
            $image->get('/media/wysiwyg/my logo.gif')
        );
    }

    public function testMissingFileOrOtherFileTypeGivesNull(): void
    {
        $this->assertNull($this->create(false, '')->get('/media/wysiwyg/a.webp'));
        $this->assertNull($this->create(true, '<svg/>')->get('/media/wysiwyg/a.svg'));
        $this->assertNull($this->create(true, 'x')->get(''));
    }

    /**
     * The class under test with one file in the media folder, or none.
     *
     * @param bool $isFile
     * @param string $content
     * @return MediaImage
     */
    private function create(bool $isFile, string $content): MediaImage
    {
        $directory = $this->createConfiguredStub(ReadInterface::class, ['isFile' => $isFile, 'readFile' => $content]);
        $store = $this->createConfiguredStub(Store::class, ['getBaseUrl' => 'https://example.test/media/']);

        return new MediaImage(
            $this->createConfiguredStub(Filesystem::class, ['getDirectoryRead' => $directory]),
            $this->createConfiguredStub(StoreManagerInterface::class, ['getStore' => $store])
        );
    }
}
