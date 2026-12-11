<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class DiscountValueFixed extends \CommercetoolsSDK\DTOs\Cart\DiscountValue
{
    public const array REQUIRED_FIELDS = [
        'money',
        'type',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Indicates how the discount is applied on [CartDiscountLineItemTarget](ctp:api:type:CartDiscountLineItemsTarget) or [CartDiscountCustomLineItemTarget](ctp:api:type:CartDiscountCustomLineItemsTarget).
     *
     * For [CartDiscountPatternTarget](ctp:api:type:CartDiscountPatternTarget), the mode can also be `ProportionateDistribution` or `EvenDistribution`.
     */
    public \CommercetoolsSDK\Enums\ApplicationModeEnum $applicationMode;
    /**
     * Money values in [cent precision](ctp:api:type:CentPrecisionMoney) or [high precision](ctp:api:type:HighPrecisionMoney) of different currencies.
     */
    public \CommercetoolsSDK\Collections\TypedMoneyArray $money;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'applicationMode' => is_string($value) ? $this->applicationMode = \CommercetoolsSDK\Enums\ApplicationModeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
