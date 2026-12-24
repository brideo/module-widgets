<?php

declare(strict_types=1);

namespace UpturnStudio\Widgets\Setup;

use Magento\Framework\App\Area;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\App\State;
use Magento\Framework\Component\ComponentRegistrar;
use Magento\Framework\Component\ComponentRegistrarInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Filesystem;
use Magento\Store\Model\Store;
use Magento\Theme\Model\ResourceModel\Theme\CollectionFactory as ThemeCollectionFactory;
use Magento\Theme\Model\Theme\Registration;
use Magento\Widget\Model\ResourceModel\Widget\Instance\CollectionFactory as InstanceCollectionFactory;
use Magento\Widget\Model\Widget\InstanceFactory;

/**
 * Creates a homepage widget from a data patch and copies the images it shows into the media folder.
 *
 * The widget belongs to the IBuys/default theme, so stores on other themes never render it.
 */
class WidgetInstaller
{
    /** The value an image chooser saves for an image this class copies, up to the file name. */
    public const MEDIA_PATH = '/media/' . self::MEDIA_FOLDER . '/';

    private const MEDIA_FOLDER = 'wysiwyg/homepage';
    private const MODULE = 'UpturnStudio_Widgets';
    private const THEME = 'IBuys/default';

    /**
     * Constructor.
     *
     * @param InstanceFactory $instanceFactory
     * @param InstanceCollectionFactory $instanceCollectionFactory
     * @param ThemeCollectionFactory $themeCollectionFactory
     * @param Registration $themeRegistration
     * @param ComponentRegistrarInterface $componentRegistrar
     * @param Filesystem $filesystem
     * @param State $appState
     */
    public function __construct(
        private readonly InstanceFactory $instanceFactory,
        private readonly InstanceCollectionFactory $instanceCollectionFactory,
        private readonly ThemeCollectionFactory $themeCollectionFactory,
        private readonly Registration $themeRegistration,
        private readonly ComponentRegistrarInterface $componentRegistrar,
        private readonly Filesystem $filesystem,
        private readonly State $appState
    ) {
    }

    /**
     * Create the widget of a homepage section, unless the theme has one already.
     *
     * @param string $type Widget block class
     * @param string $section The name in its slot, template and title, e.g. "hero"
     * @param string[] $parameters Widget parameters by name
     * @param string[] $images File names in the module's files/homepage folder
     * @return void
     * @throws LocalizedException
     */
    public function installHomeWidget(string $type, string $section, array $parameters, array $images = []): void
    {
        $this->copyImages($images);
        // Magento registers new themes only after all data patches have run.
        $this->themeRegistration->register();
        // It must be the theme's own area: while an area is emulated, a theme reports that area as its own,
        // so its folder and template are not found in any other.
        $this->appState->emulateAreaCode(
            Area::AREA_FRONTEND,
            fn () => $this->createInstance($type, $section, $parameters)
        );
    }

    /**
     * Create the widget instance.
     *
     * @param string $type
     * @param string $section
     * @param string[] $parameters
     * @return void
     * @throws LocalizedException
     */
    private function createInstance(string $type, string $section, array $parameters): void
    {
        $theme = $this->themeCollectionFactory->create()->getThemeByFullPath(Area::AREA_FRONTEND . '/' . self::THEME);
        if (!$theme->getId()) {
            throw new LocalizedException(__('Theme %1 is not registered.', self::THEME));
        }

        $existing = $this->instanceCollectionFactory->create()
            ->addFieldToFilter('instance_type', $type)
            ->addFieldToFilter('theme_id', $theme->getId());
        if ($existing->getSize() > 0) {
            return;
        }

        $container = 'ibuys.home.slot.' . $section;
        $template = 'UpturnStudio_Widgets::home/' . $section . '.phtml';
        $instance = $this->instanceFactory->create()->setData([
            'instance_type' => $type,
            'theme_id' => $theme->getId(),
            'title' => 'Homepage: ' . $section,
            'store_ids' => [Store::DEFAULT_STORE_ID],
            'sort_order' => 0,
            'widget_parameters' => $parameters,
            'page_groups' => [[
                'page_group' => 'pages',
                'pages' => [
                    'page_id' => 0,
                    'for' => 'all',
                    'layout_handle' => 'cms_index_index',
                    'block' => $container,
                    'template' => $template,
                ],
            ]],
        ])->save();

        // Core saves the widget without its layout when it cannot read the template, which would leave the
        // section blank for good. Failing here rolls the patch back so that it can run again.
        if ($instance->generateLayoutUpdateXml($container, $template) === '') {
            throw new LocalizedException(__('The template %1 of the widget cannot be read.', $template));
        }
    }

    /**
     * Copy images into the media folder, leaving any that are there already.
     *
     * @param string[] $images
     * @return void
     * @throws LocalizedException
     */
    private function copyImages(array $images): void
    {
        if ($images === []) {
            return;
        }

        $source = $this->filesystem->getDirectoryReadByPath(
            $this->componentRegistrar->getPath(ComponentRegistrar::MODULE, self::MODULE) . '/files/homepage'
        );
        $media = $this->filesystem->getDirectoryWrite(DirectoryList::MEDIA);
        foreach ($images as $image) {
            $target = self::MEDIA_FOLDER . '/' . $image;
            if (!$media->isExist($target)) {
                $media->writeFile($target, $source->readFile($image));
            }
        }
    }
}
