<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Custom;

final class Tokenizer extends \CommercetoolsSDK\DTOs\SuggestTokenizer
{
    public const array REQUIRED_FIELDS = [
        'inputs',
        'type',
    ];

    /**
     * Contains custom tokens.
     */
    public \TypedArray\StringArray $inputs;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'inputs' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->inputs = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
