<?php

declare(strict_types=1);

namespace UpturnStudio\Widgets\Setup\Patch\Data;

use Magento\Framework\Setup\Patch\DataPatchInterface;
use UpturnStudio\Widgets\Block\Widget\Home\Promos;
use UpturnStudio\Widgets\Setup\WidgetInstaller;

/**
 * Creates the homepage promos widget with the content cms_index_index.xml had.
 */
class CreateHomePromosWidget implements DataPatchInterface
{
    private const IMAGES = ['hoist.webp', 'petsafe.webp'];

    /**
     * Constructor.
     *
     * @param WidgetInstaller $widgetInstaller
     */
    public function __construct(
        private readonly WidgetInstaller $widgetInstaller
    ) {
    }

    /**
     * @inheritdoc
     */
    public function apply(): self
    {
        $this->widgetInstaller->installHomeWidget(
            Promos::class,
            'promos',
            [
                'card_1_title' => 'Summer in the backyard',
                'card_1_text' => 'Hills clotheslines and laundry essentials.',
                'card_1_cta_label' => 'Shop laundry',
                'card_1_category' => 'category/534',
                'card_1_image' => WidgetInstaller::MEDIA_PATH . 'hoist.webp',
                'card_2_title' => 'Fed and cool while you\'re out',
                'card_2_text' => 'Feeders, fountains and pet doors from PetSafe.',
                'card_2_cta_label' => 'Shop pets',
                'card_2_category' => 'category/331',
                'card_2_image' => WidgetInstaller::MEDIA_PATH . 'petsafe.webp',
            ],
            self::IMAGES
        );

        return $this;
    }

    /**
     * @inheritdoc
     */
    public static function getDependencies(): array
    {
        return [];
    }

    /**
     * @inheritdoc
     */
    public function getAliases(): array
    {
        return [];
    }
}
