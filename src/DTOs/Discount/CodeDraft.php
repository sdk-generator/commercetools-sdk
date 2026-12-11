<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Discount;

final class CodeDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'cartDiscounts',
        'code',
    ];

    protected const array VALIDATION = [
        'cartDiscounts' => [
            'minItems' => 1,
            'maxItems' => 10,
        ],
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    /**
     * Specify what CartDiscounts the API applies when you add the DiscountCode to the Cart.
     */
    public \CommercetoolsSDK\Collections\Cart\DiscountResourceIdentifierArray $cartDiscounts {
        set {
            $this->assigning('cartDiscounts', $value);
            $this->cartDiscounts = $value;
        }
    }
    /**
     * DiscountCode can only be applied to Carts that match this predicate.
     */
    public string $cartPredicate;
    /**
     * User-defined unique identifier for the DiscountCode that can be [added to the Cart](/api/projects/carts#add-discountcode) to apply the related [CartDiscounts](ctp:api:type:CartDiscount).
     * It cannot be modified after the DiscountCode is created.
     *
     * If the value is used by another Discount Code, a [DuplicateField](ctp:api:type:DuplicateFieldError) error is returned.
     */
    public string $code;
    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    public \CommercetoolsSDK\DTOs\LocalizedString $description;
    /**
     * Groups to which the DiscountCode will belong to.
     */
    public \TypedArray\StringArray $groups;
    /**
     * Only active DiscountCodes can be applied to the Cart.
     */
    public bool $isActive;
    /**
     * User-defined unique identifier for the DiscountCode.
     *
     * This field is optional for backwards compatibility reasons, but we strongly recommend setting it. Keys are mandatory for importing Discount Codes with the [Import API](/api/import-export/overview) and the [Merchant Center](/merchant-center/import-data).
     *
     * If the value is used by another Discount Code, a [DuplicateField](ctp:api:type:DuplicateFieldError) error is returned.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    /**
     * Number of times the DiscountCode can be applied.
     *
     * If not set, the DiscountCode can be applied any number of times.
     *
     * If `maxApplicationsPerCustomer` is set, each application also counts toward this limit.
     *
     * This field does not limit discount applications for Orders created from a [Recurring Order](ctp:api:type:RecurringOrder).
     * Format: int64
     */
    public int $maxApplications;
    /**
     * Number of times the DiscountCode can be applied per Customer.
     *
     * If not set, the DiscountCode can be applied any number of times.
     *
     * Each use also counts toward the `maxApplications` limit.
     *
     * This field does not limit discount applications for Orders created from a [Recurring Order](ctp:api:type:RecurringOrder).
     * Format: int64
     */
    public int $maxApplicationsPerCustomer;
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    /**
     * Date and time (UTC) from which the DiscountCode is effective. Must be earlier than `validUntil`.
     * Format: date-time
     */
    public string $validFrom;
    /**
     * Date and time (UTC) until which the DiscountCode is effective. Must be later than `validFrom`.
     * Format: date-time
     */
    public string $validUntil;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'cartPredicate' => is_string($value) ? $this->cartPredicate = $value : parent::assignMember($name, $value),
            'code' => is_string($value) ? $this->code = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'groups' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->groups = $list : parent::assignMember($name, $value),
            'isActive' => is_bool($value) ? $this->isActive = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'maxApplications' => is_int($value) ? $this->maxApplications = $value : parent::assignMember($name, $value),
            'maxApplicationsPerCustomer' => is_int($value) ? $this->maxApplicationsPerCustomer = $value : parent::assignMember($name, $value),
            'validFrom' => is_string($value) ? $this->validFrom = $value : parent::assignMember($name, $value),
            'validUntil' => is_string($value) ? $this->validUntil = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
