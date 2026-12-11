<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Search;

/**
 * Sorting parameters provided with a Search request.
 */
final class Sorting extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'field',
        'order',
    ];

    /**
     * Use any searchable field of the resource as sort criterion, or `"score"` to sort by relevance score calculated by the API.
     */
    public string $field;
    public \CommercetoolsSDK\Enums\FieldTypeEnum $fieldType;
    public \stdClass $filter;
    /**
     * String value specifying linguistic and regional preferences using the [IETF language tag format](https://en.wikipedia.org/wiki/IETF_language_tag), as described in [BCP 47](https://www.rfc-editor.org/info/bcp47/). The format combines language, script, and region using hyphen-separated subtags. For example: `en`, `en-US`, `zh-Hans-SG`.
     */
    public string $language;
    public \CommercetoolsSDK\Enums\SearchSortModeEnum $mode;
    public \CommercetoolsSDK\Enums\SearchSortOrderEnum $order;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'field' => is_string($value) ? $this->field = $value : parent::assignMember($name, $value),
            'fieldType' => is_string($value) ? $this->fieldType = \CommercetoolsSDK\Enums\FieldTypeEnum::from($value) : parent::assignMember($name, $value),
            'language' => is_string($value) ? $this->language = $value : parent::assignMember($name, $value),
            'mode' => is_string($value) ? $this->mode = \CommercetoolsSDK\Enums\SearchSortModeEnum::from($value) : parent::assignMember($name, $value),
            'order' => is_string($value) ? $this->order = \CommercetoolsSDK\Enums\SearchSortOrderEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
