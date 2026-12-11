<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class ChangeTaxModeAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'taxMode',
    ];

    public \CommercetoolsSDK\Enums\TaxModeEnum $taxMode;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'taxMode' => is_string($value) ? $this->taxMode = \CommercetoolsSDK\Enums\TaxModeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
