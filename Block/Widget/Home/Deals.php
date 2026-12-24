<?php

declare(strict_types=1);

namespace UpturnStudio\Widgets\Block\Widget\Home;

use UpturnStudio\Widgets\Block\Widget\AbstractWidget;

/**
 * Homepage deal carousel. The title and subtitle reach the template unchanged.
 */
class Deals extends AbstractWidget
{
    private const LIMIT = 8;

    /**
     * @inheritdoc
     */
    protected function prepareData(): void
    {
        $this->setData('category_id', $this->getCategoryId('category'));
        $this->setData('limit', self::LIMIT);
    }
}
