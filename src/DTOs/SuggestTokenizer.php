<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

class SuggestTokenizer extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public \CommercetoolsSDK\Enums\Type\SuggestTokenizerEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = \CommercetoolsSDK\Enums\Type\SuggestTokenizerEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
