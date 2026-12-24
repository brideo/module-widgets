# UpturnStudio_Widgets

Homepage sections for a Hyvä storefront on Magento 2 / Mage-OS, built as native widgets. Staff edit the copy, images and
categories under **Content > Widgets**, with no code changes. Images come from Magento's own media gallery and categories
from a category tree.

![The hero widget: a headline, two buttons and three product images](docs/images/hero.png)

> **Not a drop-in module.** It was built for one store. It needs that store's `IBuys_Storefront` and `IBuys_Brands`
> modules and its `IBuys/default` theme, which are not public. Use it as a working example, or replace those parts.

## Widgets

The screenshots show the widgets on a development copy of the store, so prices and products are examples.

### Homepage: hero

A headline, an intro, two buttons and up to three product images (pictured above). The savings and the "from" price are
worked out from live prices in the chosen deal category.

| Fields | Notes |
| --- | --- |
| Badge, heading (two lines), intro | Heading line 1 is required |
| Deal category | Supplies the savings and the "from" price |
| Main button text and category | Required |
| Second button text and category | Leave the text empty to hide the button |
| Left, centre and right image, each with alt text | The centre image is required |

### Homepage: departments

Five department tiles and a list of up to four more departments.

![The departments widget: five tiles with images and a list of more departments](docs/images/departments.png)

| Fields | Notes |
| --- | --- |
| Heading | Required |
| Tiles 1 to 5: category, image, text | The category gives the name and link. A tile without one is hidden |
| More departments: categories 1 to 4 | Optional |

### Homepage: deals

A carousel of the products on special in one category.

![The deals widget: a carousel of product cards with discount badges](docs/images/deals.png)

| Fields | Notes |
| --- | --- |
| Heading, text under the heading | The heading is required |
| Deal category | Required. The section is hidden when nothing in it is on special |

### Homepage: feature

A dark panel with campaign copy and three products from one category.

![The feature widget: campaign copy beside three products](docs/images/feature.png)

| Fields | Notes |
| --- | --- |
| Small text above the heading, heading, text | The heading is required |
| Button text | Leave empty to hide the button |
| Category | Required. Supplies the three products and the button link |

### Homepage: brands

A grid of up to nine brands.

![The brands widget: a row of brand logos and names](docs/images/brands.png)

| Fields | Notes |
| --- | --- |
| Heading | Required |
| Brands 1 to 9: name, image | Use the name in the Manufacturer attribute. Without an image, the theme's logo or the name shows |

### Homepage: promos

Two cards, each with an image, a short pitch and a link.

![The promos widget: two cards with an image, text and a link](docs/images/promos.png)

| Fields | Notes |
| --- | --- |
| Cards 1 and 2: heading, text, button text, category, image | A card without a heading or category is hidden |

## Requirements

- Magento 2.4.9 or Mage-OS 4.1 (the versions it was built on), PHP 8.3 to 8.5
- Hyvä Themes 1.5
- `IBuys_Storefront`, `IBuys_Brands` and the `IBuys/default` theme (not public, see above)

## Installation

1. Copy the module to `app/code/UpturnStudio/Widgets`.
2. Give the theme one container per section, in `Magento_Cms/layout/cms_index_index.xml`:

   ```xml
   <referenceContainer name="content">
       <container name="ibuys.home.slot.hero" label="Homepage: hero"/>
       <container name="ibuys.home.slot.departments" label="Homepage: departments"/>
       <container name="ibuys.home.slot.deals" label="Homepage: deals"/>
       <container name="ibuys.home.slot.feature" label="Homepage: feature"/>
       <container name="ibuys.home.slot.brands" label="Homepage: brands"/>
       <container name="ibuys.home.slot.promos" label="Homepage: promos"/>
   </referenceContainer>
   ```

3. Add the module to `tailwind.include` in the theme's `web/tailwind/hyva.config.json`, then run `npm run build` there:

   ```json
   { "src": "app/code/UpturnStudio/Widgets" }
   ```

4. Enable it:

   ```bash
   bin/magento module:enable UpturnStudio_Widgets
   bin/magento setup:upgrade
   ```

`setup:upgrade` creates one widget per section and copies its images to `pub/media/wysiwyg/homepage`. It never overwrites
a widget or an image that already exists. The starting content uses the original store's category IDs, so change
`Setup/Patch/Data` first for any other store.

## Using it on another store

- Change the theme in `Setup/WidgetInstaller.php` (`THEME`).
- Rename the `ibuys.home.slot.*` containers in `etc/widget.xml`, `Setup/WidgetInstaller.php` and the layout.
- Replace the `IBuys\…` view models and `ibuys/*` icons in `view/frontend/templates/home`.
- Set your own copy, images and category IDs in `Setup/Patch/Data`.

Magento saves the template path with each widget. If you move a template after its widget exists, save the widget again
or its section goes blank.

## Tests

From the Magento root:

```bash
vendor/bin/phpunit -c dev/tests/unit/phpunit.xml.dist --no-extensions app/code/UpturnStudio/Widgets/Test/Unit
```
