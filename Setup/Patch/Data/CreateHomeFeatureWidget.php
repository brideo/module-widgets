<?php

declare(strict_types=1);

namespace UpturnStudio\Widgets\Setup\Patch\Data;

use Magento\Framework\Setup\Patch\DataPatchInterface;
use UpturnStudio\Widgets\Block\Widget\Home\Feature;
use UpturnStudio\Widgets\Setup\WidgetInstaller;

/**
 * Creates the homepage feature widget with the content cms_index_index.xml had.
 */
class CreateHomeFeatureWidget implements DataPatchInterface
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
            Feature::class,
            'feature',
            [
                'eyebrow' => 'Outdoor living',
                'title' => 'Keep the alfresco going after dark',
                'text' => 'Heatstrip radiant heaters warm people, not the air, so they work '
                    . 'under a covered patio when the evening turns.',
                'cta_label' => 'Shop alfresco heaters',
                'category' => 'category/459',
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
