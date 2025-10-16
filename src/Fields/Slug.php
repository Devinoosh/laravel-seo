<?php

namespace Devinosh\Seo\Fields;

use Devinosh\Seo\Contracts\SeoAbstract;

class Slug extends SeoAbstract
{

    public function check(): void
    {
        if (in_array($this->field, $this->exclude, true))
            return ;

        if (mb_strlen($this->value) > 40) {
            $this->messages[] = [
                'label' => 'warning',
                'msg' => trans('Seo::seo.slug-is-long'),
            ];
        }

        if ($this->value != '') {
            if ($this->checkFocalKeywordInItems($this->value) !== false)
                $this->messages[] = [
                    'label' => 'success',
                    'msg' => trans('Seo::seo.url-good')
                ];
            else
                $this->messages[] = [
                    'label' => 'warning',
                    'msg' => trans('Seo::seo.url-no-focal-keyword')
                ];
        }
    }
}
