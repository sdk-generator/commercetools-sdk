<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class DiscountPatternTarget extends \CommercetoolsSDK\DTOs\Cart\DiscountTarget
{
    public const array REQUIRED_FIELDS = [
        'selectionMode',
        'targetPattern',
        'triggerPattern',
        'type',
    ];

    /**
     * Maximum number of times the Discount can apply on a Cart.
     *
     * If empty or not set, the Discount will apply indefinitely.
     */
    public int $maxOccurrence;
    public \CommercetoolsSDK\Enums\SelectionMode\SelectionModeEnum $selectionMode;
    /**
     * Defines the set of units of (Custom) Line Items in a Cart on which the Discount is applied.
     *
     * Based on the availability of matching units and the limits from the `triggerPattern` or `maxOccurrence`, the `targetPattern` can match multiple times.
     *
     * This array cannot be empty.
     */
    public \CommercetoolsSDK\Collections\PatternComponentArray $targetPattern;
    /**
     * Defines the set of units of (Custom) Line Items in a Cart that trigger a discount application.
     *
     * Based on the availability of matching units, the `triggerPattern` can match multiple times, limiting the number of maximum times the discount will be applied.
     * The units matched in the `triggerPattern` are excluded and not considered for the `targetPattern`.
     *
     * To further limit the discount application, set the `maxOccurrence`.
     */
    public \CommercetoolsSDK\Collections\PatternComponentArray $triggerPattern;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'maxOccurrence' => is_int($value) ? $this->maxOccurrence = $value : parent::assignMember($name, $value),
            'selectionMode' => is_string($value) ? $this->selectionMode = \CommercetoolsSDK\Enums\SelectionMode\SelectionModeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
