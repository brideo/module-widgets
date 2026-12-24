<?php

declare(strict_types=1);

namespace UpturnStudio\Widgets\Block\Widget\Home;

use UpturnStudio\Widgets\Block\Widget\AbstractWidget;

/**
 * "Shop by department" tiles. The title reaches the template unchanged.
 */
class Departments extends AbstractWidget
{
    private const TILES = 5;
    private const MORE_CATEGORIES = 4;

    /**
     * @inheritdoc
     */
    protected function prepareData(): void
    {
        $tiles = [];
        for ($i = 1; $i <= self::TILES; $i++) {
            $categoryId = $this->getCategoryId('tile_' . $i . '_category');
            if ($categoryId > 0) {
                $tiles[] = [
                    'category_id' => $categoryId,
                    'image' => $this->getImage('tile_' . $i . '_image'),
                    'blurb' => $this->getText('tile_' . $i . '_blurb'),
                ];
            }
        }
        $this->setData('tiles', $tiles);

        $more = [];
        for ($i = 1; $i <= self::MORE_CATEGORIES; $i++) {
            $more[] = $this->getCategoryId('more_' . $i . '_category');
        }
        $this->setData('more_category_ids', array_values(array_filter($more)));
    }
}
