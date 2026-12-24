<?php

declare(strict_types=1);

namespace UpturnStudio\Widgets\Block\Widget;

use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use Magento\Widget\Block\BlockInterface;
use UpturnStudio\Widgets\Model\MediaImage;

/**
 * Base for widgets whose template expects nested data.
 *
 * Widget parameters are flat strings. Each widget rebuilds, in prepareData(), the arrays its template used
 * to get from layout XML, so the template hardly changes.
 */
abstract class AbstractWidget extends Template implements BlockInterface
{
    /**
     * Constructor.
     *
     * @param Context $context
     * @param MediaImage $mediaImage
     * @param mixed[] $data
     */
    public function __construct(
        Context $context,
        private readonly MediaImage $mediaImage,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Set the data the template reads.
     *
     * @return void
     */
    abstract protected function prepareData(): void;

    /**
     * @inheritdoc
     */
    protected function _beforeToHtml()
    {
        $this->prepareData();

        return parent::_beforeToHtml();
    }

    /**
     * A text parameter, trimmed.
     *
     * @param string $key
     * @return string
     */
    protected function getText(string $key): string
    {
        return trim((string) $this->getData($key));
    }

    /**
     * The ID from a category chooser, which saves "category/327" or "category/327/2".
     *
     * @param string $key
     * @return int 0 when nothing is chosen
     */
    protected function getCategoryId(string $key): int
    {
        return preg_match('~^(?:category/)?(\d+)~', $this->getText($key), $match) === 1 ? (int) $match[1] : 0;
    }

    /**
     * The image from an image chooser, or null when there is none to show.
     *
     * @param string $key
     * @return array{url: string, width: int, height: int}|null
     */
    protected function getImage(string $key): ?array
    {
        return $this->mediaImage->get($this->getText($key));
    }
}
