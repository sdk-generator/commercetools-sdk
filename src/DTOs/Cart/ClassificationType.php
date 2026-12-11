<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class ClassificationType extends \CommercetoolsSDK\DTOs\ShippingRateInputType
{
    public const array REQUIRED_FIELDS = [
        'type',
        'values',
    ];

    /**
     * The classification items that can be used for specifying any [ShippingRatePriceTier](ctp:api:type:ShippingRatePriceTier).
     */
    public \CommercetoolsSDK\Collections\Custom\FieldLocalizedEnumValueArray $values;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'values' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->values = new \CommercetoolsSDK\Collections\Custom\FieldLocalizedEnumValueArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Custom\FieldLocalizedEnumValue::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
