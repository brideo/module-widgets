<?php

declare(strict_types=1);

namespace UpturnStudio\Widgets\Setup\Patch\Data;

use Magento\Framework\Setup\Patch\DataPatchInterface;
use UpturnStudio\Widgets\Block\Widget\Home\Deals;
use UpturnStudio\Widgets\Setup\WidgetInstaller;

/**
 * Creates the homepage deals widget with the content cms_index_index.xml had.
 */
class CreateHomeDealsWidget implements DataPatchInterface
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
            Deals::class,
            'deals',
            [
                'title' => 'This week\'s cooling deals',
                'subtitle' => 'On special while summer stock lasts',
                'category' => 'category/327',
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
