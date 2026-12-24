<?php

declare(strict_types=1);

namespace UpturnStudio\Widgets\Model;

use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\Filesystem;
use Magento\Framework\UrlInterface;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Turns the value an image chooser saves into a URL with its real width and height.
 */
class MediaImage
{
    /**
     * Constructor.
     *
     * @param Filesystem $filesystem
     * @param StoreManagerInterface $storeManager
     */
    public function __construct(
        private readonly Filesystem $filesystem,
        private readonly StoreManagerInterface $storeManager
    ) {
    }

    /**
     * The image, or null when the value is empty, the file is missing or it is not a raster image.
     *
     * The size is read from the file so that an editor can never cause layout shift with a wrong one.
     *
     * @param string $value
     * @return array{url: string, width: int, height: int}|null
     */
    public function get(string $value): ?array
    {
        $path = $this->getRelativePath($value);
        if ($path === '') {
            return null;
        }

        try {
            $directory = $this->filesystem->getDirectoryRead(DirectoryList::MEDIA);
            if (!$directory->isFile($path)) {
                return null;
            }
            $size = getimagesizefromstring($directory->readFile($path));
        } catch (\Exception) {
            // A damaged file: PHP raises a notice, which Magento turns into an exception.
            return null;
        }
        if ($size === false) {
            return null;
        }

        return ['url' => $this->getUrl($path), 'width' => $size[0], 'height' => $size[1]];
    }

    /**
     * The path inside pub/media.
     *
     * The media browser returns "/media/wysiwyg/a.webp", or "/pub/media/..." on some hosts.
     *
     * @param string $value
     * @return string Empty when the value cannot be a media file
     */
    public function getRelativePath(string $value): string
    {
        $path = ltrim((string) preg_replace('~^(?:.*?/)?media/~', '', trim($value)), '/');

        return in_array('..', explode('/', $path), true) || str_contains($path, '{{') ? '' : $path;
    }

    /**
     * Public URL of a path inside pub/media.
     *
     * @param string $path
     * @return string
     */
    private function getUrl(string $path): string
    {
        return $this->storeManager->getStore()->getBaseUrl(UrlInterface::URL_TYPE_MEDIA)
            . implode('/', array_map('rawurlencode', explode('/', $path)));
    }
}
