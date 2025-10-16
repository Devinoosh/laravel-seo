<?php

namespace Devinosh\Seo\Fields;

use Devinosh\Seo\Contracts\SeoAbstract;
use DOMDocument;

/**
 * Class Content
 *
 * Analyzes content fields for SEO quality.
 * Checks length, links, images, and focal keyword usage.
 *
 * @package Laravelcity\Seo\Fields
 */
class Content extends SeoAbstract
{
    /**
     * Perform SEO checks on the content value.
     */
    public function check(): void
    {
        if (in_array($this->field, $this->exclude, true))
            return ;

        // ✅ Content length check
        $contentLength = mb_strlen($this->value);
        $minLength = $this->config['content_min_length'] ?? 100;

        if ($contentLength < $minLength) {
            $this->messages[] = [
                'label' => 'warning',
                'msg'   => trans('Seo::seo.content-limit-char', [
                    'number' => $contentLength,
                    'min'    => $minLength,
                ]),
            ];
        } else {
            $this->messages[] = [
                'label' => 'success',
                'msg'   => trans('Seo::seo.content-limit-char-up', [
                    'number' => $contentLength,
                    'min'    => $minLength,
                ]),
            ];
        }

        // ✅ Load HTML safely
        $dom = $this->loadDom($this->value);

        // ✅ Analyze links
        $this->analyzeLinks($dom);

        // ✅ Analyze images
        $this->analyzeImages($dom);
    }


    /**
     * Analyze links and add messages accordingly.
     */
    protected function analyzeLinks(\DOMDocument $dom): void
    {
        $links = $dom->getElementsByTagName('a');
        $linkCount = $links->length;

        if ($linkCount === 0) {
            $this->messages[] = [
                'label' => 'warning',
                'msg'   => trans('Seo::seo.content-no-link'),
            ];
            return;
        }

        $nofollow = 0;
        $follow = 0;

        foreach ($links as $link) {
            $rel = strtolower(trim($link->getAttribute('rel')));
            if ($rel === 'nofollow') {
                $nofollow++;
            } else {
                $follow++;
            }
        }

        $this->messages[] = [
            'label' => 'success',
            'msg'   => trans('Seo::seo.content-follow-no-follow', [
                'follow'   => $follow,
                'nofollow' => $nofollow,
            ]),
        ];
    }

    /**
     * Analyze images and their alt attributes.
     */
    protected function analyzeImages(\DOMDocument $dom): void
    {
        $images = $dom->getElementsByTagName('img');
        $imgCount = $images->length;

        if ($imgCount === 0) {
            $this->messages[] = [
                'label' => 'warning',
                'msg'   => trans('Seo::seo.content-no-photo'),
            ];
            return;
        }

        $altMissing = 0;
        $altNoFocal = 0;

        foreach ($images as $img) {
            $altText = trim($img->getAttribute('alt') ?? '');

            if ($altText === '') {
                $altMissing++;
                continue;
            }

            if (!$this->checkFocalKeywordInItems($altText)) {
                $altNoFocal++;
            }
        }

        if ($altMissing > 0) {
            $this->messages[] = [
                'label' => 'warning',
                'msg'   => trans('Seo::seo.content-photo-no-alt'),
            ];
        }

        if ($altNoFocal > 0) {
            $this->messages[] = [
                'label' => 'warning',
                'msg'   => trans('Seo::seo.content-photo-alt-no-focal-keyword'),
            ];
        }
    }
}
