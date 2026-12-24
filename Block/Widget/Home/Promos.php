<?php

declare(strict_types=1);

namespace UpturnStudio\Widgets\Block\Widget\Home;

use UpturnStudio\Widgets\Block\Widget\AbstractWidget;

/**
 * Homepage promo cards. A card needs a heading and a category.
 */
class Promos extends AbstractWidget
{
    private const CARDS = 2;

    /**
     * @inheritdoc
     */
    protected function prepareData(): void
    {
        $cards = [];
        for ($i = 1; $i <= self::CARDS; $i++) {
            $prefix = 'card_' . $i . '_';
            $title = $this->getText($prefix . 'title');
            $categoryId = $this->getCategoryId($prefix . 'category');
            if ($title !== '' && $categoryId > 0) {
                $cards[] = [
                    'title' => $title,
                    'text' => $this->getText($prefix . 'text'),
                    'cta_label' => $this->getText($prefix . 'cta_label'),
                    'category_id' => $categoryId,
                    'image' => $this->getImage($prefix . 'image'),
                ];
            }
        }
        $this->setData('cards', $cards);
    }
}
