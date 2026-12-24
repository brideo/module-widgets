<?php

declare(strict_types=1);

namespace UpturnStudio\Widgets\Test\Unit\Block\Widget\Home;

use Magento\Framework\View\Element\Template\Context;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;
use UpturnStudio\Widgets\Block\Widget\AbstractWidget;
use UpturnStudio\Widgets\Block\Widget\Home\Brands;
use UpturnStudio\Widgets\Block\Widget\Home\Deals;
use UpturnStudio\Widgets\Block\Widget\Home\Departments;
use UpturnStudio\Widgets\Block\Widget\Home\Feature;
use UpturnStudio\Widgets\Block\Widget\Home\Hero;
use UpturnStudio\Widgets\Block\Widget\Home\Promos;
use UpturnStudio\Widgets\Model\MediaImage;

/**
 * The data each homepage section's template gets from its flat widget parameters.
 */
#[CoversClass(AbstractWidget::class)]
#[CoversClass(Hero::class)]
#[CoversClass(Departments::class)]
#[CoversClass(Deals::class)]
#[CoversClass(Feature::class)]
#[CoversClass(Brands::class)]
#[CoversClass(Promos::class)]
class WidgetDataTest extends TestCase
{
    private const IMAGE = ['url' => 'https://example.test/media/a.webp', 'width' => 20, 'height' => 10];

    public function testHero(): void
    {
        $block = $this->prepare(Hero::class, [
            'deal_category' => 'category/465',
            'primary_label' => ' Shop cooling ',
            'primary_category' => 'category/327/1',
            'secondary_label' => '',
            'secondary_category' => 'category/465',
            'image_left' => 'missing.webp',
            'image_left_alt' => 'Not shown',
            'image_centre' => 'a.webp',
            'image_centre_alt' => 'A cooler',
        ]);

        $this->assertSame(465, $block->getData('deal_category_id'));
        $this->assertSame(['label' => 'Shop cooling', 'category_id' => 327], $block->getData('primary_cta'));
        $this->assertSame(['label' => '', 'category_id' => 0], $block->getData('secondary_cta'));
        $this->assertSame([self::IMAGE + ['slot' => 'centre', 'alt' => 'A cooler']], $block->getData('images'));
    }

    public function testDepartments(): void
    {
        $block = $this->prepare(Departments::class, [
            'tile_1_category' => 'category/310',
            'tile_1_image' => 'a.webp',
            'tile_1_blurb' => 'Coolers',
            'tile_2_image' => 'a.webp',
            'tile_2_blurb' => 'No category',
            'tile_5_category' => 'category/329',
            'more_1_category' => 'category/350',
            'more_4_category' => 'category/328',
        ]);

        $this->assertSame([
            ['category_id' => 310, 'image' => self::IMAGE, 'blurb' => 'Coolers'],
            ['category_id' => 329, 'image' => null, 'blurb' => ''],
        ], $block->getData('tiles'));
        $this->assertSame([350, 328], $block->getData('more_category_ids'));
    }

    public function testDeals(): void
    {
        $block = $this->prepare(Deals::class, ['title' => 'Deals', 'category' => 'category/327']);

        $this->assertSame('Deals', $block->getData('title'));
        $this->assertSame(327, $block->getData('category_id'));
        $this->assertSame(8, $block->getData('limit'));
    }

    public function testFeature(): void
    {
        $this->assertSame(
            459,
            $this->prepare(Feature::class, ['category' => 'category/459'])->getData('category_id')
        );
        $this->assertSame(0, $this->prepare(Feature::class, ['category' => ''])->getData('category_id'));
    }

    public function testBrands(): void
    {
        $block = $this->prepare(Brands::class, [
            'brand_1_name' => 'Dimplex',
            'brand_2_name' => ' ',
            'brand_2_image' => 'a.webp',
            'brand_9_name' => 'HotPod',
            'brand_9_image' => 'a.webp',
        ]);

        $this->assertSame([
            ['name' => 'Dimplex', 'image' => null],
            ['name' => 'HotPod', 'image' => self::IMAGE],
        ], $block->getData('brands'));
    }

    public function testPromos(): void
    {
        $block = $this->prepare(Promos::class, [
            'card_1_title' => 'No category',
            'card_2_title' => 'Pets',
            'card_2_text' => 'Feeders.',
            'card_2_category' => 'category/331',
            'card_2_image' => 'a.webp',
        ]);

        $this->assertSame([[
            'title' => 'Pets',
            'text' => 'Feeders.',
            'cta_label' => '',
            'category_id' => 331,
            'image' => self::IMAGE,
        ]], $block->getData('cards'));
    }

    /**
     * A widget with its template data prepared. Only "a.webp" is an existing image.
     *
     * @param class-string<AbstractWidget> $class
     * @param array<string, string> $parameters
     * @return AbstractWidget
     */
    private function prepare(string $class, array $parameters): AbstractWidget
    {
        $mediaImage = $this->createStub(MediaImage::class);
        $mediaImage->method('get')->willReturnCallback(
            static fn (string $value): ?array => $value === 'a.webp' ? self::IMAGE : null
        );
        $block = new $class($this->createStub(Context::class), $mediaImage, $parameters);
        (new ReflectionMethod($block, 'prepareData'))->invoke($block);

        return $block;
    }
}
