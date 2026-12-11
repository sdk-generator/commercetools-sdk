<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class DiscountValueRelativeDraft extends \CommercetoolsSDK\DTOs\Cart\DiscountValueDraft
{
    public const array REQUIRED_FIELDS = [
        'permyriad',
        'type',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Determines how the discount applies when using [CartDiscountPatternTarget](ctp:api:type:CartDiscountPatternTarget).
     *
     * - If the mode is `IndividualApplication`, the discounted percentage is applied on each unit's price. The units matching the `triggerPattern` are not considered.
     * - If the mode is `ProportionateDistribution` and `EvenDistribution` the discounted value is calculated from the total value of the units matching the `targetPattern` and distributed among the units matching the `targetPattern` or `triggerPattern`. These modes are allowed only if [CartDiscountPatternTarget](ctp:api:type:CartDiscountPatternTarget) `triggerPattern` is non-empty.
     */
    public \CommercetoolsSDK\Enums\ApplicationModeEnum $applicationMode;
    /**
     * Fraction (per ten thousand) the price is reduced by. For example, `1000` will result in a 10% price reduction.
     * Format: int64
     */
    public int $permyriad;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'applicationMode' => is_string($value) ? $this->applicationMode = \CommercetoolsSDK\Enums\ApplicationModeEnum::from($value) : parent::assignMember($name, $value),
            'permyriad' => is_int($value) ? $this->permyriad = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
