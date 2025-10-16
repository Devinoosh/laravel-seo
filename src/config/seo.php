<?php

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
