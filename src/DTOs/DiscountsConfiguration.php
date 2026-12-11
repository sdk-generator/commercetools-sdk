<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Holds the configuration for behavior of Product and Cart Discounts.
 */
final class DiscountsConfiguration extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'discountCombinationMode',
    ];

    public \CommercetoolsSDK\Enums\CombinationModeEnum $discountCombinationMode;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'discountCombinationMode' => is_string($value) ? $this->discountCombinationMode = \CommercetoolsSDK\Enums\CombinationModeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
