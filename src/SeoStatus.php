<?php

namespace Devinosh\Seo;

enum SeoStatus: string
{
    case good = 'good';
    case normal = 'normal';
    case bad = 'bad';

    /**
     * برگرداندن ترجمه فارسی وضعیت
     */
    public function label(): string
    {
        return match ($this) {
            self::good   => trans('Seo::seo.good'),
            self::normal => trans('Seo::seo.normal'),
            self::bad    => trans('Seo::seo.bad'),
        };
    }

    /**
     * رنگ مرتبط با هر وضعیت
     */
    public function color(): string
    {
        return match ($this) {
            self::good   => 'green',
            self::normal => 'orange',
            self::bad    => 'red',
        };
    }

    /**
     * کلاس نمایشی برای استفاده در UI
     */
    public function className(): string
    {
        return match ($this) {
            self::good   => 'success',
            self::normal => 'warning',
            self::bad    => 'error',
        };
    }

    /**
     * برگرداندن Enum از مقدار string
     */
    public static function fromString(string $value): ?self
    {
        return match ($value) {
            'good' => self::good,
            'normal' => self::normal,
            'bad' => self::bad,
            default => null,
        };
    }
}
