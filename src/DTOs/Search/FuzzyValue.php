<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Search;

final class FuzzyValue extends \CommercetoolsSDK\DTOs\Search\QueryExpressionValue
{
    public const array REQUIRED_FIELDS = [
        'field',
        'level',
        'value',
    ];

    protected const array VALIDATION = [
        'level' => [
            'minimum' => 0,
            'maximum' => 2,
            'format' => 'int32',
        ],
    ];

    /**
     * String value specifying linguistic and regional preferences using the [IETF language tag format](https://en.wikipedia.org/wiki/IETF_language_tag), as described in [BCP 47](https://www.rfc-editor.org/info/bcp47/). The format combines language, script, and region using hyphen-separated subtags. For example: `en`, `en-US`, `zh-Hans-SG`.
     */
    public string $language;
    /**
     * The maximum fuzziness level desired for the search term. Allowed values are `0`, `1`, and `2`. The API automatically adjusts the effective fuzziness level based on the length of the search term if it exceeds the maximum allowed for the given string length according to the following rules:
     *
     * * Terms with 1-2 characters: 0 (exact match)
     * * Terms with 3-5 characters: 1 (up to one difference is allowed)
     * * Terms with more than 5 characters: 2 (up to two differences are allowed)
     * Format: int32
     */
    public int $level {
        set {
            $this->assigning('level', $value);
            $this->level = $value;
        }
    }
    public \CommercetoolsSDK\Enums\SearchMatchTypeEnum $mustMatch;
    /**
     * The search term to find fuzzy matches for. If multiple terms are provided (separated by whitespace), the fuzziness level is applied to each term individually.
     */
    public mixed $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'language' => is_string($value) ? $this->language = $value : parent::assignMember($name, $value),
            'level' => is_int($value) ? $this->level = $value : parent::assignMember($name, $value),
            'mustMatch' => is_string($value) ? $this->mustMatch = \CommercetoolsSDK\Enums\SearchMatchTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
