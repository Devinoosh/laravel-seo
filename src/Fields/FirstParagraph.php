<?php

namespace Devinosh\Seo\Fields;

use Devinosh\Seo\Contracts\SeoAbstract;
use DOMDocument;
use Illuminate\Support\Facades\Log;

/**
 * Class FirstParagraph
 *
 * Checks the first paragraph of the content for SEO factors:
 * - Presence of links
 * - Keyword placement
 * - Paragraph length
 *
 * @package Laravelcity\Seo\Fields
 */
class FirstParagraph extends SeoAbstract
{
    /**
     * Perform SEO checks for the first paragraph.
     */
    public function check(): void
    {
        if (in_array($this->field, $this->exclude, true))
            return ;

        $config = config('seo');

        // ✅ Parse paragraph HTML safely
        $dom = $this->loadDom($this->value);

        // ✅ Check for links
        $links = $dom->getElementsByTagName('a');
        if ($links->length === 0) {
            $this->messages[] = [
                'label' => 'warning',
                'msg'   => trans('Seo::seo.first_paragraph-no-link'),
            ];
        }

        // ✅ Check paragraph length
        $maxLength = $config['first_paragraph-max-length'] ?? 350;
        $length = $this->strLen();

        if ($length > $maxLength) {
            $this->messages[] = [
                'label' => 'warning',
                'msg'   => trans('Seo::seo.first_paragraph-size', [
                    'number' => $maxLength,
                ]),
            ];
        }

        // ✅ Check for focal keyword
        if (!empty($this->value) && !$this->checkFocalKeywordInItems($this->value)) {
            $this->messages[] = [
                'label' => 'danger',
                'msg'   => trans('Seo::seo.first_paragraph-no-focal-keyword'),
            ];
        }
    }
}
