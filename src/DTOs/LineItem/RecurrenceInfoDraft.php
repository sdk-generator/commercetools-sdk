<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\LineItem;

/**
 * Information about recurring orders and frequencies.
 */
final class RecurrenceInfoDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'priceSelectionMode',
        'recurrencePolicy',
    ];

    public \CommercetoolsSDK\Enums\SelectionMode\PriceEnum $priceSelectionMode;
    public \CommercetoolsSDK\DTOs\RecurrencePolicy\ResourceIdentifier $recurrencePolicy;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'priceSelectionMode' => is_string($value) ? $this->priceSelectionMode = \CommercetoolsSDK\Enums\SelectionMode\PriceEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
