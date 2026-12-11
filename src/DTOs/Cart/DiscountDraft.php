<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class DiscountDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'cartPredicate',
        'name',
        'value',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
        'stores' => [
            'maxItems' => 500,
        ],
    ];

    /**
     * Valid [Cart Predicate](/api/projects/predicates#cart-predicates).
     */
    public string $cartPredicate;
    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    public \CommercetoolsSDK\DTOs\LocalizedString $description;
    public \CommercetoolsSDK\DTOs\Discount\GroupResourceIdentifier $discountGroup;
    /**
     * Only active Discounts can be applied to the Cart.
     * If the [limit](/api/limits#cart-discounts) for active Cart Discounts is reached, a [MaxCartDiscountsReached](ctp:api:type:MaxCartDiscountsReachedError) error is returned.
     */
    public bool $isActive;
    /**
     * User-defined unique identifier for the CartDiscount.
     *
     * If the value is used by another Cart Discount, a [DuplicateField](ctp:api:type:DuplicateFieldError) error is returned.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    public \CommercetoolsSDK\DTOs\RecurringOrder\ScopeDraft $recurringOrderScope;
    /**
     * States whether the Discount can only be used in a connection with a [DiscountCode](ctp:api:type:DiscountCode).
     */
    public bool $requiresDiscountCode;
    /**
     * Value between `0` and `1` that determines the order in which the CartDiscounts will be applied; a CartDiscount with a higher value will be prioritized.
     *
     * If the value is used by another Cart Discount or Discount Group, a [DuplicateField](ctp:api:type:DuplicateFieldError) error is returned.
     *
     * If the CartDiscount is part of a DiscountGroup, it will use the sort order of the DiscountGroup.
     */
    public string $sortOrder;
    /**
     * Specifies whether the application of this discount causes the following discounts to be ignored.
     */
    public \CommercetoolsSDK\Enums\StackingModeEnum $stackingMode;
    /**
     * - If defined, the Cart Discount applies on [Carts](ctp:api:type:Cart) having a [Store](ctp:api:type:Store) matching any Store defined for this field.
     * - If not defined, the Cart Discount applies on all Carts, irrespective of a Store.
     *
     * If the referenced Stores exceed the [limit](/api/limits#cart-discounts-stores), a [MaxStoreReferencesReached](ctp:api:type:MaxStoreReferencesReachedError) error is returned.
     *
     * If the referenced Stores exceed the [limit](/api/limits#cart-discounts) for Cart Discounts that do not require a Discount Code, a [StoreCartDiscountsLimitReached](ctp:api:type:StoreCartDiscountsLimitReachedError) error is returned.
     */
    public \CommercetoolsSDK\Collections\Store\ResourceIdentifierArray $stores {
        set {
            $this->assigning('stores', $value);
            $this->stores = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\Cart\DiscountTarget $target;
    /**
     * Date and time (UTC) from which the Discount is effective.
     * Format: date-time
     */
    public string $validFrom;
    /**
     * Date and time (UTC) until which the Discount is effective.
     * Format: date-time
     */
    public string $validUntil;
    public \CommercetoolsSDK\DTOs\Cart\DiscountValueDraft $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'cartPredicate' => is_string($value) ? $this->cartPredicate = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'isActive' => is_bool($value) ? $this->isActive = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'recurringOrderScope' => $value instanceof \stdClass ? $this->recurringOrderScope = new \CommercetoolsSDK\DTOs\RecurringOrder\ScopeDraft($value) : parent::assignMember($name, $value),
            'requiresDiscountCode' => is_bool($value) ? $this->requiresDiscountCode = $value : parent::assignMember($name, $value),
            'sortOrder' => is_string($value) ? $this->sortOrder = $value : parent::assignMember($name, $value),
            'stackingMode' => is_string($value) ? $this->stackingMode = \CommercetoolsSDK\Enums\StackingModeEnum::from($value) : parent::assignMember($name, $value),
            'target' => $value instanceof \stdClass ? $this->target = new \CommercetoolsSDK\DTOs\Cart\DiscountTarget($value) : parent::assignMember($name, $value),
            'validFrom' => is_string($value) ? $this->validFrom = $value : parent::assignMember($name, $value),
            'validUntil' => is_string($value) ? $this->validUntil = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
