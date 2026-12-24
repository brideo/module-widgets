<?php

declare(strict_types=1);

namespace UpturnStudio\Widgets\Block\Adminhtml\Widget;

use Magento\Backend\Block\Widget\Button;
use Magento\Catalog\Block\Adminhtml\Category\Widget\Chooser;
use Magento\Framework\Data\Form\Element\AbstractElement;

/**
 * Category picker for an optional widget parameter. The core one has no way to choose nothing again.
 */
class CategoryChooser extends Chooser
{
    /**
     * Add a "clear" button to the core category picker. Called by the widget options form.
     *
     * The core block keeps the value in a hidden field "<id>value" and shows the name in "<id>label".
     *
     * @param AbstractElement $element
     * @return AbstractElement
     */
    public function prepareElementHtml(AbstractElement $element): AbstractElement
    {
        parent::prepareElementHtml($element);

        $clear = sprintf(
            "require(['jquery'], function ($) {"
            . "var field = $('input[type=\"hidden\"][name=\"%s\"]');"
            . "field.val('').trigger('change');"
            . "$('#' + field.attr('id').replace(/value$/, 'label')).text('%s');"
            . '});',
            $this->_escaper->escapeJs((string) $element->getName()),
            $this->_escaper->escapeJs((string) __('Not Selected'))
        );
        $button = $this->getLayout()->createBlock(Button::class)
            ->setData(['label' => (string) __('Clear'), 'type' => 'button', 'onclick' => $clear]);
        $element->setData('after_element_html', $element->getData('after_element_html') . $button->toHtml());

        return $element;
    }
}
