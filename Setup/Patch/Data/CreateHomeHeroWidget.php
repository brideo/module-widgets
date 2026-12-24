<?php

declare(strict_types=1);

namespace UpturnStudio\Widgets\Setup\Patch\Data;

use Magento\Framework\Setup\Patch\DataPatchInterface;
use UpturnStudio\Widgets\Block\Widget\Home\Hero;
use UpturnStudio\Widgets\Setup\WidgetInstaller;

/**
 * Creates the homepage hero widget with the content cms_index_index.xml had.
 */
class CreateHomeHeroWidget implements DataPatchInterface
{
    private const IMAGES = ['dcevp48dg.webp', 'dcp40fs.webp', 'rpc34mcwf.webp'];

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
            Hero::class,
            'hero',
            [
                'badge' => 'Summer cooling event',
                'heading_line_1' => 'Stay cool',
                'heading_line_2' => 'all summer long',
                'intro' => 'Evaporative coolers, fans and air conditioners from Dimplex, Bonaire '
                    . 'and Fanmaster, sent from Australian stock.',
                'deal_category' => 'category/465',
                'primary_label' => 'Shop cooling',
                'primary_category' => 'category/327',
                'secondary_label' => 'Compare evaporative coolers',
                'secondary_category' => 'category/465',
                'image_left' => WidgetInstaller::MEDIA_PATH . 'dcevp48dg.webp',
                'image_left_alt' => 'Dimplex 48L evaporative cooler',
                'image_centre' => WidgetInstaller::MEDIA_PATH . 'dcp40fs.webp',
                'image_centre_alt' => 'Dimplex 3.8kW portable air conditioner',
                'image_right' => WidgetInstaller::MEDIA_PATH . 'rpc34mcwf.webp',
                'image_right_alt' => 'Rinnai 3.4kW portable air conditioner',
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
