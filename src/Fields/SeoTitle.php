<?php

namespace Devinosh\Seo\Fields;


use Devinosh\Seo\Contracts\SeoAbstract;

class SeoTitle extends SeoAbstract
{


    public function check(): void
    {
        if (in_array($this->field, $this->exclude, true))
            return ;

        if ($this->value != '') {

            if ($this->checkFocalKeywordInItems($this->value) !== false) {
                $mod_focal_keyword = str_replace(' ', '-', $this->focal_keyword_field);
                $value_new = str_replace($this->focal_keyword_field, $mod_focal_keyword, $this->value);
                $ex = explode(' ', $value_new);

                if ($this->checkFocalKeywordInItems(str_replace('-', ' ', $ex[0])) !== false) {
                    $this->messages[] = [
                        'label' => 'success',
                        'msg' => trans('Seo::seo.seo-title-has-focal-keyword-in-begin'),
                    ];
                } else {
                    $this->messages[] = [
                        'label' => 'warning',
                        'msg' => trans('Seo::seo.seo-title-has-focal-keyword-but-not-begin'),
                    ];
                }
            } else {
                $this->messages[] = [
                    'label' => 'danger',
                    'msg' => trans('Seo::seo.seo-title-no-focal-keyword'),
                ];
            }

            if (mb_strlen($this->value) > $this->config['title_max_length']) {
                $this->messages[] = [
                    'label' => 'warning',
                    'msg' => trans('Seo::seo.seo-title-limit-character', ['number' => $this->config['title_max_length']]),
                ];
            }
        } else {
            $this->messages[] = [
                'label' => 'danger',
                'msg' => trans('Seo::seo.seo-title-no'),
            ];
        }
    }
}
