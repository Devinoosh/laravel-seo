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

                if (strpos( $this->value, $this->focal_keyword)===0) {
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

            if ($this->strLen() > $this->config['title_max_length']) {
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
