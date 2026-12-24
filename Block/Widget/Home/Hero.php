<?php

declare(strict_types=1);

namespace UpturnStudio\Widgets\Block\Widget\Home;

use UpturnStudio\Widgets\Block\Widget\AbstractWidget;

/**
 * Homepage hero. The badge, headings and intro reach the template unchanged.
 */
class Hero extends AbstractWidget
{
    private const IMAGE_SLOTS = ['left', 'centre', 'right'];

    /**
     * @inheritdoc
     */
    protected function prepareData(): void
    {
        $this->setData('deal_category_id', $this->getCategoryId('deal_category'));
        $this->setData('primary_cta', $this->getCta('primary'));
        $this->setData('secondary_cta', $this->getCta('secondary'));

        $images = [];
        foreach (self::IMAGE_SLOTS as $slot) {
            $image = $this->getImage('image_' . $slot);
            if ($image !== null) {
                $images[] = $image + ['slot' => $slot, 'alt' => $this->getText('image_' . $slot . '_alt')];
            }
        }
        $this->setData('images', $images);
    }

    /**
     * A button. Without a label it has no category, so the template leaves it out.
     *
     * @param string $prefix
     * @return array{label: string, category_id: int}
     */
    private function getCta(string $prefix): array
    {
        $label = $this->getText($prefix . '_label');

        return [
            'label' => $label,
            'category_id' => $label === '' ? 0 : $this->getCategoryId($prefix . '_category'),
        ];
    }
}
