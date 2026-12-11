<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class DiscountValueAbsoluteDraft extends \CommercetoolsSDK\DTOs\Cart\DiscountValueDraft
{
    public const array REQUIRED_FIELDS = [
        'money',
        'type',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\Enums\ApplicationModeEnum $applicationMode;
    /**
     * Money values in different currencies.
     * An absolute Cart Discount will match a price only if the array contains a value with the same currency. For example, if it contains 10€ and 15$, the matching € price will be decreased by 10€ and the matching $ price will be decreased by 15$.
     *
     * If the array is empty or has multiple values of the same currency, the API returns an [InvalidOperation](ctp:api:type:InvalidOperationError) error.
     */
    public \CommercetoolsSDK\Collections\MoneyArray $money;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'applicationMode' => is_string($value) ? $this->applicationMode = \CommercetoolsSDK\Enums\ApplicationModeEnum::from($value) : parent::assignMember($name, $value),
            'money' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->money = new \CommercetoolsSDK\Collections\MoneyArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Money::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
