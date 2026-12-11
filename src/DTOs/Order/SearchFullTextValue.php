<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class SearchFullTextValue extends \CommercetoolsSDK\DTOs\Order\SearchQueryExpressionValue
{
    public const array REQUIRED_FIELDS = [
        'field',
        'value',
    ];

    protected const array VALIDATION = [
        'boost' => [
            'format' => 'int32',
        ],
    ];

    public string $language;
    public \CommercetoolsSDK\Enums\SearchMatchTypeEnum $mustMatch;
    public string $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'language' => is_string($value) ? $this->language = $value : parent::assignMember($name, $value),
            'mustMatch' => is_string($value) ? $this->mustMatch = \CommercetoolsSDK\Enums\SearchMatchTypeEnum::from($value) : parent::assignMember($name, $value),
            'value' => is_string($value) ? $this->value = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
