<?php

namespace Devinosh\Seo\Fields;

use Devinosh\Seo\Contracts\SeoAbstract;

class Title extends SeoAbstract
{
    public function check(): void
    {
        if (in_array($this->field, $this->exclude, true))
            return ;

        if ($this->value == '') {
            $this->messages[] = [
                'label' => 'danger',
                'msg' => trans('Seo::seo.title-no'),
            ];
        } else {
            if (mb_strlen($this->value) > $this->config['title_max_length'] || mb_strlen($this->value) < $this->config['title_min_length']) {
                $this->messages[] = [
                    'label' => 'warning',
                    'msg' => trans('Seo::seo.title-limit', ['min' => $this->config['title_min_length'], 'max' => $this->config['title_max_length']]),
                ];
            } elseif (mb_strlen($this->value) >= $this->config['title_min_length'] && mb_strlen($this->value) <= $this->config['title_max_length']) {
                $this->messages[] = [
                    'label' => 'success',
                    'msg' => trans('Seo::seo.title-good'),
                ];
            }
        }
    }
}
