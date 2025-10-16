<?php

namespace Devinosh\Seo;

use Illuminate\Database\Eloquent\Model;
use Exception;
use Illuminate\Support\Facades\Log;

class SeoManager
{
    protected array $classMap = [];
    protected array $messages = [];
    protected ?array $point = null;

    /**
     * SeoManager constructor.
     */
    public function __construct(
        protected Model $model,
        protected string $focalKeywordField,
        protected ?string $focalKeywordValue = '',
        protected ?string $orderId = '',
        protected array $exclude = []
    ) {
        $fields = config('seo.fields', []);

        foreach ($fields as $field => $class) {
            $instance = new $class();

            $instance
                ->setExclude($exclude)
                ->setModel($model)
                ->setModelId($orderId)
                ->setValue('', $field)
                ->setFocalKeywordField($focalKeywordField)
                ->setFocalKeyword(request()->input($focalKeywordField, $focalKeywordValue));

            $this->classMap[$field] = $instance;
        }
    }

    /**
     * Set a value for a field.
     */
    public function setValue(string $field, mixed $value): static
    {
        $fields = array_keys(config('seo.fields', []));

        if (!in_array($field, $fields, true)) {
            throw new Exception(
                trans('Seo::seo.not_found_key', ['fields' => implode(' , ', $fields)])
            );
        }

        $this->classMap[$field]->setValue($value, $field);
        return $this;
    }

    /**
     * Get a field's current value.
     */
    public function getValue(string $field): mixed
    {
        $fields = array_keys(config('seo.fields', []));

        if (!in_array($field, $fields, true)) {
            throw new Exception(
                trans('Seo::seo.not_found_key', ['fields' => implode(' , ', $fields)])
            );
        }

        return $this->classMap[$field]->getValue();
    }

    /**
     * Run all SEO checks.
     */
    public function check(): static
    {
        foreach ($this->classMap as $instance) {
            $instance->check();
        }

        $this->messages = collect($this->classMap)
            ->flatMap(fn($instance) => $instance->messages ?? [])
            ->map(fn($msg) => [
                'label' => $msg['label'] ?? 'info',
                'msg'   => $msg['msg'] ?? '',
            ])
            ->values()
            ->toArray();

        $this->point = $this->calculatePoints();

        return $this;
    }

    /**
     * Build the final SEO result summary.
     */
    public function result(): array
    {
        $title = $this->getValue('seo_title') ?: $this->getValue('title') ?: 'Post title or SEO title';
        $description = $this->getValue('description')
            ? mb_substr($this->getValue('description'), 0, 180)
            : 'Description or content snippet';

        $slug = $this->getValue('slug') ?? '';
        $url = $this->makeUrl($slug);

        return [
            'messages' => $this->getMessages(),
            'point'    => $this->getPoint(),
            'url'      => $url,
            'title'    => $title,
            'description' => $description,
        ];
    }

    public function makeUrl(string $url): string
    {
        return rtrim(env('APP_CLIENT_URL', 'http://localhost:3000'), '/') . '/blog/' . ltrim($url, '/');
    }

    public function getMessages(): array
    {
        return $this->messages;
    }

    public function getPoint(): ?array
    {
        return $this->point;
    }

    /**
     * Compare number with 100 difference.
     */
    protected function disagreementWith100(float $num): float
    {
        return 100 - $num;
    }

    /**
     * Calculate SEO status based on message labels.
     */
    protected function calculatePoints(): array
    {
        if (empty($this->messages)) {
            $status = SeoStatus::good;
            return [
                'point' => $status->value,
                'label' => $status->label(),
                'class' => $status->className(),
                'precent' => ['good' => 100, 'normal' => 0, 'bad' => 0],
            ];
        }

        $stats = collect(SeoStatus::cases())
            ->mapWithKeys(fn ($status) => [$status->value => 0])
            ->toArray();

        foreach ($this->messages as $item) {
            match ($item['label']) {
                'success' => $stats[SeoStatus::good->value]++,
                'warning' => $stats[SeoStatus::normal->value]++,
                'danger'  => $stats[SeoStatus::bad->value]++,
                default   => null,
            };
        }

        $total = max(1, array_sum($stats)); // prevent division by zero

        $goodPercent = ($stats[SeoStatus::good->value] * 100) / $total;
        $normalPercent = ($stats[SeoStatus::normal->value] * 100) / $total;
        $badPercent = ($stats[SeoStatus::bad->value] * 100) / $total;

        $goodNormalPercent = (($stats[SeoStatus::good->value] + $stats[SeoStatus::normal->value]) * 100) / $total;
        $badNormalPercent = (($stats[SeoStatus::bad->value] + $stats[SeoStatus::normal->value]) * 100) / $total;

        $status = SeoStatus::normal;

        if ($this->disagreementWith100($goodPercent) < $this->disagreementWith100($badNormalPercent)) {
            if ($badPercent > 0) {
                $status = SeoStatus::normal;
            } elseif ($stats[SeoStatus::normal->value] <= 2) {
                $status = SeoStatus::good;
            }
        } else {
            if ($goodPercent >= $normalPercent) {
                $status = SeoStatus::normal;
            } elseif ($normalPercent == $badPercent) {
                $status = SeoStatus::bad;
            } elseif ($badPercent > $normalPercent) {
                $status = SeoStatus::bad;
            }
        }

        return [
            'point' => $status->value,
            'label' => $status->label(),
            'class' => $status->className(),
            'precent' => [
                'good' => $goodPercent,
                'normal' => $normalPercent,
                'bad' => $badPercent,
                'goodNormal' => $goodNormalPercent,
                'badNormal' => $badNormalPercent,
            ],
        ];
    }
}
