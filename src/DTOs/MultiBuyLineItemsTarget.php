<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class MultiBuyLineItemsTarget extends \CommercetoolsSDK\DTOs\Cart\DiscountTarget
{
    public const array REQUIRED_FIELDS = [
        'discountedQuantity',
        'predicate',
        'selectionMode',
        'triggerQuantity',
        'type',
    ];

    protected const array VALIDATION = [
        'discountedQuantity' => [
            'minimum' => 1,
        ],
        'triggerQuantity' => [
            'minimum' => 2,
        ],
    ];

    /**
     * Quantity of Line Items discounted per application of this Discount.
     * It must be less than or equal to the `triggerQuantity`.
     */
    public int $discountedQuantity {
        set {
            $this->assigning('discountedQuantity', $value);
            $this->discountedQuantity = $value;
        }
    }
    /**
     * Maximum number of times this Discount can be applied.
     * Do not set if the Discount should be applied an unlimited number of times.
     */
    public int $maxOccurrence;
    /**
     * Valid [LineItem target predicate](/api/projects/predicates#lineitem-field-identifiers). The Discount will be applied to Line Items that are matched by the predicate.
     */
    public string $predicate;
    public \CommercetoolsSDK\Enums\SelectionMode\SelectionModeEnum $selectionMode;
    /**
     * Quantity of Line Items required to trigger an application of this Discount.
     */
    public int $triggerQuantity {
        set {
            $this->assigning('triggerQuantity', $value);
            $this->triggerQuantity = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'discountedQuantity' => is_int($value) ? $this->discountedQuantity = $value : parent::assignMember($name, $value),
            'maxOccurrence' => is_int($value) ? $this->maxOccurrence = $value : parent::assignMember($name, $value),
            'predicate' => is_string($value) ? $this->predicate = $value : parent::assignMember($name, $value),
            'selectionMode' => is_string($value) ? $this->selectionMode = \CommercetoolsSDK\Enums\SelectionMode\SelectionModeEnum::from($value) : parent::assignMember($name, $value),
            'triggerQuantity' => is_int($value) ? $this->triggerQuantity = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
