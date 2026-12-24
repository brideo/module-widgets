<?php

declare(strict_types=1);

namespace UpturnStudio\Widgets\Block\Widget\Home;

use UpturnStudio\Widgets\Block\Widget\AbstractWidget;

/**
 * "Brands we stock" grid. The title reaches the template unchanged.
 */
class Brands extends AbstractWidget
{
    private const BRANDS = 9;

    /**
     * @inheritdoc
     */
    protected function prepareData(): void
    {
        $brands = [];
        for ($i = 1; $i <= self::BRANDS; $i++) {
            $name = $this->getText('brand_' . $i . '_name');
            if ($name !== '') {
                $brands[] = ['name' => $name, 'image' => $this->getImage('brand_' . $i . '_image')];
            }
        }
        $this->setData('brands', $brands);
    }
}
