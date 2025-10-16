<?php

namespace Devinosh\Seo\Fields;

use Devinosh\Seo\Contracts\SeoAbstract;

class FocalKeyword extends SeoAbstract
{
    public function check(): void
    {
        if (in_array($this->field, $this->exclude, true))
            return ;

        if ($this->value == '') {
            $this->messages[] = [
                'label' => 'danger' ,
                'msg' => trans('Seo::seo.focal-keyword-notfound') ,
            ];
        } else {
            if ($this->model->where($this->focal_keyword_field ,'like', "%".$this->value."%")->where($this->model->getKeyName() , '<>' , $this->model_id)->count() > 0)
                $this->messages[] = [
                    'label' => 'warning' ,
                    'msg' => trans('Seo::seo.focal-keyword-already-exist') ,
                ];
            else
                $this->messages[] = [
                    'label' => 'success' ,
                    'msg' => trans('Seo::seo.focal-keyword-not-used') ,
                ];
        }
    }
}
