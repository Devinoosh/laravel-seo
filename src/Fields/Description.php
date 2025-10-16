<?php

namespace Devinosh\Seo\Fields;

use Devinosh\Seo\Contracts\SeoAbstract;

/**
 * Class Description
 *
 * Performs SEO analysis on the meta description.
 * Checks for focal keyword presence and optimal length.
 *
 * @package Laravelcity\Seo\Fields
 */
class Description extends SeoAbstract
{
    /**
     * Perform SEO checks for the description field.
     */
    public function check(): void
    {
        if (in_array($this->field, $this->exclude, true))
            return ;

        $valueLength = mb_strlen($this->value);

        // ✅ If description is empty
        if ($this->value === '') {
            $this->messages[] = [
                'label' => 'danger',
                'msg'   => trans('Seo::seo.description-no'),
            ];
            return;
        }

        // ✅ Check for focal keyword
        if ($this->checkFocalKeywordInItems($this->value)) {
            $this->messages[] = [
                'label' => 'success',
                'msg'   => trans('Seo::seo.description-is-focal-keyword'),
            ];
        } else {
            $this->messages[] = [
                'label' => 'danger',
                'msg'   => trans('Seo::seo.description-no-focal-keyword'),
            ];
        }

        // ✅ Check for optimal length
        $minLength = $this->config['description_min_length'] ?? 120;
        $maxLength = $this->config['description_max_length'] ?? 160;
        $optimalMin = 120;
        $optimalMax = 150;

        if ($valueLength >= $optimalMin && $valueLength <= $optimalMax) {
            $this->messages[] = [
                'label' => 'success',
                'msg'   => trans('Seo::seo.description-good-length'),
            ];
            return;
        }

        if ($valueLength < $minLength) {
            $this->messages[] = [
                'label' => 'warning',
                'msg'   => trans('Seo::seo.description-is-low'),
            ];
        }

        if ($valueLength > $maxLength) {
            $this->messages[] = [
                'label' => 'danger',
                'msg'   => trans('Seo::seo.description-limit', [
                    'max' => $maxLength,
                ]),
            ];
        }
    }
}
