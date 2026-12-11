<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Search;

final class FullTextPrefixValue extends \CommercetoolsSDK\DTOs\Search\QueryExpressionValue
{
    public const array REQUIRED_FIELDS = [
        'field',
        'value',
    ];

    /**
     * String value specifying linguistic and regional preferences using the [IETF language tag format](https://en.wikipedia.org/wiki/IETF_language_tag), as described in [BCP 47](https://www.rfc-editor.org/info/bcp47/). The format combines language, script, and region using hyphen-separated subtags. For example: `en`, `en-US`, `zh-Hans-SG`.
     */
    public string $language;
    public \CommercetoolsSDK\Enums\SearchMatchTypeEnum $mustMatch;
    public mixed $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'language' => is_string($value) ? $this->language = $value : parent::assignMember($name, $value),
            'mustMatch' => is_string($value) ? $this->mustMatch = \CommercetoolsSDK\Enums\SearchMatchTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
