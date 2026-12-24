<?php

declare(strict_types=1);

namespace UpturnStudio\Widgets\Setup\Patch\Data;

use Magento\Framework\Setup\Patch\DataPatchInterface;
use UpturnStudio\Widgets\Block\Widget\Home\Departments;
use UpturnStudio\Widgets\Setup\WidgetInstaller;

/**
 * Creates the homepage departments widget with the content cms_index_index.xml had.
 */
class CreateHomeDepartmentsWidget implements DataPatchInterface
{
    private const IMAGES = ['dcevp48dg.webp', 'je14dx.webp', 'petsafe.webp', 'hoist.webp', 'hotpod.webp'];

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
            Departments::class,
            'departments',
            [
                'title' => 'Shop by department',
                'tile_1_category' => 'category/310',
                'tile_1_image' => WidgetInstaller::MEDIA_PATH . 'dcevp48dg.webp',
                'tile_1_blurb' => 'Coolers, fans, heaters',
                'tile_2_category' => 'category/330',
                'tile_2_image' => WidgetInstaller::MEDIA_PATH . 'je14dx.webp',
                'tile_2_blurb' => 'Darts, backyard games',
                'tile_3_category' => 'category/331',
                'tile_3_image' => WidgetInstaller::MEDIA_PATH . 'petsafe.webp',
                'tile_3_blurb' => 'Feeders, doors, beds',
                'tile_4_category' => 'category/346',
                'tile_4_image' => WidgetInstaller::MEDIA_PATH . 'hoist.webp',
                'tile_4_blurb' => 'Clotheslines, garden',
                'tile_5_category' => 'category/329',
                'tile_5_image' => WidgetInstaller::MEDIA_PATH . 'hotpod.webp',
                'tile_5_blurb' => 'Heat packs, air care',
                'more_1_category' => 'category/350',
                'more_2_category' => 'category/349',
                'more_3_category' => 'category/311',
                'more_4_category' => 'category/328',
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
