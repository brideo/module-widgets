<?php

declare(strict_types=1);

namespace UpturnStudio\Widgets\Block\Widget\Home;

use UpturnStudio\Widgets\Block\Widget\AbstractWidget;

/**
 * Homepage feature banner. The eyebrow, title, text and button text reach the template unchanged.
 */
class Feature extends AbstractWidget
{
    /**
     * @inheritdoc
     */
    protected function prepareData(): void
    {
        $this->setData('category_id', $this->getCategoryId('category'));
    }
}
