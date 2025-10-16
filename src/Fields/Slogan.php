<?php

namespace Devinosh\Seo\Fields;


use Devinosh\Seo\Contracts\SeoAbstract;

class Slogan extends SeoAbstract
{
    public function check(): void
    {
        if (in_array($this->field, $this->exclude, true))
            return ;

        if (empty($this->value))
            $this->messages[] = [
                'label' => 'warning',
                'msg' => trans('Seo::seo.slogan-empty'),
            ];
    }

}
