# devinosh SEO Package

A powerful SEO management package for Laravel, inspired by Yoast SEO. Easily analyze your content and improve your SEO
by checking titles, meta descriptions, content length, focus keywords, images, and more.

![SEO Dashboard Screenshot](/docs/img.png)

## Installation

Install the package via Composer:

```php
composer require devinosh/laravel-seo
```

### Publish Configs

Publish the config file and translation files:

```php
php artisan vendor:publish --provider="Devinosh\Seo\SeoServiceProvider" --tag=seo
```

This will publish the **config/seo.php** file where you can customize SEO fields and settings.

### Auto-discovery / Service Provider

If you are using Laravel < 11, add the service provider manually in config/app.php:

```php
'providers' => [
// ...
\Devinosh\Seo\SeoServiceProvider::class,
],
```

Laravel 11+ supports package auto-discovery, so this step is optional.

### Configuration

config/seo.php example:

```php
return [
    'fields'=>[
        'title'=>\Devinosh\Seo\Fields\Title::class,
        'seo_title'=>\Devinosh\Seo\Fields\SeoTitle::class,
        'focal_keyword'=>\Devinosh\Seo\Fields\FocalKeyword::class,
        'description'=>\Devinosh\Seo\Fields\Description::class,
        'first_paragraph'=>\Devinosh\Seo\Fields\FirstParagraph::class,
        'slug'=>\Devinosh\Seo\Fields\Slug::class,
        'content'=>\Devinosh\Seo\Fields\Content::class,
        'slogan'=>\Devinosh\Seo\Fields\Slogan::class,
    ],

    /* config fields details */

    'title_max_length' => 68 ,
    'title_min_length' => 15 ,
    'content_min_length' => 300 ,
    'first_paragraph_max_length' => 350 ,
    'description_min_length' => 80 ,
    'description_max_length' => 168 ,
];
```

### Usage

Initialize SEO Manager

```php
use Devinosh\Seo\SeoManager;
use App\Models\Post;

$seo = new SeoManager(
    new Post(),
    'seo_focal_keyword',
    request()->input('seo_focal_keyword', ''),
    request()->input('id', ''),
    ['slug'] // exclude fields if needed
);

#Set values
$seo->setValue('title', request()->input('title', ''))
    ->setValue('seo_title', request()->input('seo_title', ''))
    ->setValue('description', request()->input('description', ''))
    ->setValue('first_paragraph', request()->input('first_paragraph', ''))
    ->setValue('focal_keyword', request()->input('seo_focal_keyword', ''))
    ->setValue('slug', request()->input('slug', ''))
    ->setValue('content', request()->input('content', ''))
    ->setValue('slogan', request()->input('slogan', ''));

#Run SEO check
$seo->check();

$result = $seo->result();

#Example output
{
    "messages": [
        {"label":"success","msg":"Content length is sufficient"},
        {"label":"warning","msg":"First paragraph has no links"}
    ],
    "point": {
        "point": "normal",
        "label": "Normal",
        "html": "<span class='warning'>Normal</span>",
        "class": "warning",
        "precent": {"good": 50,"normal": 40,"bad": 10,"goodNormal": 90,"badNormal": 50}
    },
    "url": "http://localhost:3000/blog/my-post",
    "title": "SEO Title",
    "description": "Meta description or truncated content"
}

```

### Fields

**Title** – Checks title length.

**SEO Title** – Checks SEO optimized title.

**Focal Keyword** – Checks if focus keyword exists in content.

**Description** – Checks meta description length and keyword presence.

**First Paragraph** – Checks first paragraph for keyword and links.

**Content** – Checks content length, links, images, and alt text.

**Slug** – Checks URL slug.

**Slogan** – Optional SEO slogan check.

### SEO Status

The package uses SeoStatus enum for status reporting:


| key     | Label  | class | 
|:--------|:-------|:-----|
| good    | Good   |success|
| normal  | Normal |warning|
| bad     |  Bad |red|


### Access via enum:

```php
$status = SeoStatus::GOOD;
echo $status->label();      // "Good"
echo $status->color();      // "green"
echo $status->className();  // "success"
```