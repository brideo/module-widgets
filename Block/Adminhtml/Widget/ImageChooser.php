<?php

declare(strict_types=1);

namespace UpturnStudio\Widgets\Block\Adminhtml\Widget;

use Magento\Backend\Block\Template;
use Magento\Backend\Block\Template\Context;
use Magento\Backend\Block\Widget\Button;
use Magento\Cms\Helper\Wysiwyg\Images;
use Magento\Framework\Data\Form\Element\AbstractElement;
use Magento\Framework\Data\Form\Element\Factory as ElementFactory;
use Magento\Ui\Component\Form\Element\DataType\Media\OpenDialogUrl;

/**
 * Image picker for a widget parameter: a text field with buttons that open the media browser and clear it.
 */
class ImageChooser extends Template
{
    /** Folder the media browser opens in. */
    private const START_FOLDER = 'wysiwyg';

    /**
     * Constructor.
     *
     * @param Context $context
     * @param Images $imagesHelper
     * @param OpenDialogUrl $openDialogUrl
     * @param ElementFactory $elementFactory
     * @param mixed[] $data
     */
    public function __construct(
        Context $context,
        private readonly Images $imagesHelper,
        private readonly OpenDialogUrl $openDialogUrl,
        private readonly ElementFactory $elementFactory,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Add a text field and the buttons. Called by the widget options form.
     *
     * Magento renders a block parameter as a label, which is never submitted, so the field is added here.
     *
     * @param AbstractElement $element
     * @return AbstractElement
     */
    public function prepareElementHtml(AbstractElement $element): AbstractElement
    {
        $input = $this->elementFactory->create('text', ['data' => $element->getData()]);
        $input->setId($element->getId());
        $input->setForm($element->getForm());
        $input->setClass('widget-option input-text admin__control-text');
        if ($element->getRequired()) {
            $input->addClass('required-entry');
        }

        $element->setData(
            'after_element_html',
            $input->getElementHtml() . $this->getButtonsHtml((string) $input->getHtmlId())
        );
        // The label would print the path a second time.
        $element->setValue('');

        return $element;
    }

    /**
     * The "select" and "clear" buttons.
     *
     * The force_static_path flag makes the media browser return a plain path. Without it the field gets an
     * admin directive URL, which does not work on the storefront.
     *
     * @param string $fieldId
     * @return string
     */
    private function getButtonsHtml(string $fieldId): string
    {
        // current_tree_path is required: MediabrowserUtility.setPathId() throws without it.
        $url = $this->getUrl($this->openDialogUrl->get(), [
            'current_tree_path' => $this->imagesHelper->idEncode(self::START_FOLDER),
            'target_element_id' => $fieldId,
        ]);
        $id = $this->_escaper->escapeJs($fieldId);
        $label = (string) ($this->getData('config/button/open') ?: 'Select Image...');

        $open = sprintf(
            "require(['jquery', 'mage/adminhtml/browser'], function ($) {"
            . "$('#%s').data('force_static_path', 1);"
            . "MediabrowserUtility.openDialog('%s', null, null, '%s', {targetElementId: '%s'});"
            . '});',
            $id,
            $this->_escaper->escapeJs($url),
            $this->_escaper->escapeJs((string) __('Select Image')),
            $id
        );
        $clear = sprintf("require(['jquery'], function ($) { $('#%s').val('').trigger('change'); });", $id);

        return $this->getButtonHtml((string) __($label), $open) . $this->getButtonHtml((string) __('Clear'), $clear);
    }

    /**
     * One button. The core block prints its handler in a way the admin's CSP allows.
     *
     * @param string $label
     * @param string $onclick
     * @return string
     */
    private function getButtonHtml(string $label, string $onclick): string
    {
        return $this->getLayout()->createBlock(Button::class)
            ->setData(['label' => $label, 'type' => 'button', 'onclick' => $onclick])
            ->toHtml();
    }
}
