<?php

namespace Devinosh\Seo\Contracts;

/**
 * Base abstract class for all SEO analyzers.
 *
 * Provides common functionality for analyzing different fields (title, content, etc.)
 * and managing focal keywords, models, and general SEO state.
 *
 * @package Devinosh\Seo
 */
abstract class SeoAbstract
{
    /**
     * @var array Messages generated during SEO checks.
     */
    public array $messages = [];

    /**
     * @var string The field value to be analyzed.
     */
    protected string $value = '';

    /**
     * @var string The name of the field being analyzed.
     */
    protected string $field = '';

    /**
     * @var array Fields to exclude from certain checks.
     */
    protected array $exclude = [];

    /**
     * @var string|null The status of the SEO check (good, normal, bad, etc.)
     */
    protected ?string $status = null;

    /**
     * @var mixed|null The model instance being analyzed.
     */
    protected mixed $model = null;

    /**
     * @var int|string|null The model ID associated with this analysis.
     */
    protected int|string|null $model_id = null;

    /**
     * @var int The total SEO points accumulated.
     */
    protected int $point = 0;

    /**
     * @var string|null The name of the field containing the focal keyword.
     */
    protected ?string $focal_keyword_field = null;

    /**
     * @var string|null The main keyword used for SEO checks.
     */
    protected ?string $focal_keyword = null;

    /**
     * @var array configs.
     */
    protected array $config = [];

    public function __construct()
    {
        $this->config = config('seo');
    }

    /**
     * Set excluded fields.
     */
    public function setExclude(array $fields = []): static
    {
        $this->exclude = $fields;
        return $this;
    }

    /**
     * Set the value and field name for SEO analysis.
     */
    public function setValue(?string $value = '', string $field = ''): static
    {
        $this->value = $value;
        $this->field = $field;
        return $this;
    }

    /**
     * Define which field represents the focal keyword.
     */
    public function setFocalKeywordField(?string $name): static
    {
        $this->focal_keyword_field = $name;
        return $this;
    }

    /**
     * Set the focal keyword used for content analysis.
     */
    public function setFocalKeyword(?string $keyword): static
    {
        $this->focal_keyword = $keyword;
        return $this;
    }

    /**
     * Associate an Eloquent model instance with the SEO analysis.
     */
    public function setModel(mixed $model): static
    {
        $this->model = $model;
        return $this;
    }

    /**
     * Set the model ID for this SEO analysis.
     */
    public function setModelId($id): static
    {
        $this->model_id = $id;
        return $this;
    }

    /**
     * Get the raw field value.
     */
    public function getValue(): string
    {
        return $this->value;
    }

    /**
     * Check if the focal keyword exists in a given item (case-insensitive).
     */
    public function checkFocalKeywordInItems(?string $item): bool
    {
        if (!$item || !$this->focal_keyword) {
            return false;
        }

        return mb_stripos(
                $this->normalizeText($item),
                $this->normalizeText($this->focal_keyword),
                0,
                'UTF-8'
            ) !== false;
    }

    /**
     * Get the character count of the field, excluding spaces and HTML tags.
     */
    public function strLen(): int
    {
        return mb_strlen(
            preg_replace('/\s+/u', '', strip_tags($this->value)),
            'UTF-8'
        );
    }

    /**
     * Normalize text by removing invisible Unicode characters.
     */
    public function normalizeText(?string $text): string
    {
        return preg_replace('/[\x{200B}-\x{200D}\x{FEFF}]/u', ' ', $text);
    }

    /**
     * Load and prepare DOMDocument from given HTML.
     */
    protected function loadDom(?string $html): \DOMDocument
    {
        $dom = new \DOMDocument('1.0', 'UTF-8');
        libxml_use_internal_errors(true);

        $encodedHtml = mb_convert_encoding($html ?: '<p></p>', 'HTML-ENTITIES', 'UTF-8');
        @$dom->loadHTML('<?xml encoding="UTF-8">' . $encodedHtml, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

        libxml_clear_errors();
        return $dom;
    }

    public function checkHasFieldInExclude(): void
    {
        if (empty($this->value) && in_array($this->field, $this->exclude, true)) {
            return;
        }
    }

    /**
     * Perform the SEO check — must be implemented by subclasses.
     */
    abstract public function check();

}
