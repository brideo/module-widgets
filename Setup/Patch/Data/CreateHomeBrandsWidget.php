<?php

declare(strict_types=1);

namespace UpturnStudio\Widgets\Setup\Patch\Data;

use Magento\Framework\Setup\Patch\DataPatchInterface;
use UpturnStudio\Widgets\Block\Widget\Home\Brands;
use UpturnStudio\Widgets\Setup\WidgetInstaller;

/**
 * Creates the homepage brands widget with the content cms_index_index.xml had. The logos come from the theme.
 */
class CreateHomeBrandsWidget implements DataPatchInterface
{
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
            Brands::class,
            'brands',
            [
                'title' => 'Brands we stock',
                'brand_1_name' => 'Dimplex',
                'brand_2_name' => 'Rinnai',
                'brand_3_name' => 'Heatstrip',
                'brand_4_name' => 'Hills',
                'brand_5_name' => 'PetSafe',
                'brand_6_name' => 'Harrows',
                'brand_7_name' => 'Bonaire',
                'brand_8_name' => 'Nobo',
                'brand_9_name' => 'HotPod',
            ]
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
