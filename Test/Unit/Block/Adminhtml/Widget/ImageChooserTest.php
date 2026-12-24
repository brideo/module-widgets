<?php

declare(strict_types=1);

namespace UpturnStudio\Widgets\Test\Unit\Block\Adminhtml\Widget;

use Magento\Backend\Block\Template\Context;
use Magento\Backend\Block\Widget\Button;
use Magento\Cms\Helper\Wysiwyg\Images;
use Magento\Framework\Data\Form;
use Magento\Framework\Data\Form\Element\CollectionFactory;
use Magento\Framework\Data\Form\Element\Factory as ElementFactory;
use Magento\Framework\Data\Form\Element\Label;
use Magento\Framework\Data\Form\Element\Text;
use Magento\Framework\Escaper;
use Magento\Framework\Math\Random;
use Magento\Framework\TestFramework\Unit\Helper\ObjectManager;
use Magento\Framework\UrlInterface;
use Magento\Framework\View\Helper\SecureHtmlRenderer;
use Magento\Framework\View\LayoutInterface;
use Magento\Ui\Component\Form\Element\DataType\Media\OpenDialogUrl;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use UpturnStudio\Widgets\Block\Adminhtml\Widget\ImageChooser;

#[CoversClass(ImageChooser::class)]
#[AllowMockObjectsWithoutExpectations]
class ImageChooserTest extends TestCase
{
    /**
     * Magento passes a label, which a form never submits, so the value must be in a real field.
     */
    public function testAddsASubmittableFieldWithTheSavedValue(): void
    {
        (new ObjectManager($this))->prepareObjectManager([
            [SecureHtmlRenderer::class, $this->createStub(SecureHtmlRenderer::class)],
            [Random::class, $this->createConfiguredStub(Random::class, ['getRandomString' => 'abc'])],
        ]);
        $escaper = new Escaper();
        $form = $this->createStub(Form::class);
        $arguments = [
            $this->createStub(ElementFactory::class),
            $this->createStub(CollectionFactory::class),
            $escaper,
        ];
        $label = new Label(...[...$arguments, [
            'name' => 'parameters[image_left]',
            'value' => '/media/wysiwyg/a.webp',
            'required' => true,
        ]]);
        $label->setId('image_left');
        $label->setForm($form);

        $elementFactory = $this->createStub(ElementFactory::class);
        $elementFactory->method('create')->willReturnCallback(
            static fn (string $type, array $config): Text => new Text(...[...$arguments, $config['data']])
        );
        $button = $this->createConfiguredStub(Button::class, ['toHtml' => '<button></button>']);
        $button->method('setData')->willReturnSelf();
        $context = $this->createConfiguredStub(Context::class, [
            'getEscaper' => $escaper,
            'getUrlBuilder' => $this->createConfiguredStub(UrlInterface::class, ['getUrl' => 'https://example.test/']),
            'getLayout' => $this->createConfiguredStub(LayoutInterface::class, ['createBlock' => $button]),
        ]);

        $chooser = new ImageChooser(
            $context,
            $this->createConfiguredStub(Images::class, ['idEncode' => 'x']),
            $this->createConfiguredStub(OpenDialogUrl::class, ['get' => 'cms/wysiwyg_images/index']),
            $elementFactory
        );
        $html = (string) $chooser->prepareElementHtml($label)->getData('after_element_html');

        $this->assertStringContainsString('name="parameters[image_left]"', $html);
        $this->assertStringContainsString('value="/media/wysiwyg/a.webp"', $html);
        $this->assertStringContainsString('required-entry', $html);
        $this->assertSame(2, substr_count($html, '<button>'));
        $this->assertSame('', $label->getValue());
    }
}
