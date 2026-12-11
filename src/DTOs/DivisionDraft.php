<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Draft type to model divisions that are part of a [Company](ctp:api:type:Company) or a higher-order [Division](ctp:api:type:Division).
 * Contains the fields and values of the generic [BusinessUnitDraft](ctp:api:type:BusinessUnitDraft) that are used specifically for creating a Division.
 */
final class DivisionDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'key',
        'name',
        'parentUnit',
        'unitType',
    ];

    protected const array VALIDATION = [
        'associates' => [
            'maxItems' => 2000,
        ],
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    /**
     * Addresses used by the Business Unit.
     */
    public \CommercetoolsSDK\Collections\Base\AddressArray $addresses;
    /**
     * Determines whether the Division can inherit Approval Rules from a parent.
     */
    public \CommercetoolsSDK\Enums\ApprovalRuleModeEnum $approvalRuleMode;
    /**
     * Determines whether the Division can inherit Associates from a parent.
     */
    public \CommercetoolsSDK\Enums\ApprovalRuleModeEnum $associateMode;
    /**
     * List of members that are part of the Business Unit in specific [roles](ctp:api:type:AssociateRole).
     */
    public \CommercetoolsSDK\Collections\AssociateDraftArray $associates {
        set {
            $this->assigning('associates', $value);
            $this->associates = $value;
        }
    }
    /**
     * Indexes of entries in `addresses` to set as billing addresses.
     * The `billingAddressIds` of the [Customer](ctp:api:type:Customer) will be replaced by these addresses.
     */
    public \TypedArray\IntegerArray $billingAddresses;
    /**
     * Email address of the Business Unit.
     */
    public string $contactEmail;
    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    /**
     * Customer Groups to assign the Business Unit to.
     *
     * They are considered during [line Item price selection](/api/pricing-and-discounts-apis-overview#line-item-price-selection), if provided (non-null).
     */
    public \CommercetoolsSDK\Collections\Customer\GroupAssignmentDraftArray $customerGroupAssignments;
    /**
     * Index of the entry in `addresses` to set as the default billing address.
     */
    public int $defaultBillingAddress;
    /**
     * Index of the entry in `addresses` to set as the default shipping address.
     */
    public int $defaultShippingAddress;
    /**
     * User-defined unique and immutable identifier for the Business Unit.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    /**
     * Name of the Business Unit.
     */
    public string $name;
    public \CommercetoolsSDK\DTOs\BusinessUnit\ResourceIdentifier $parentUnit;
    /**
     * Indexes of entries in `addresses` to set as shipping addresses.
     * The `shippingAddressIds` of the [Customer](ctp:api:type:Customer) will be replaced by these addresses.
     */
    public \TypedArray\IntegerArray $shippingAddresses;
    /**
     * Indicates whether the Business Unit can be edited and used in [Orders](/api/projects/orders).
     */
    public \CommercetoolsSDK\Enums\RuleStatusEnum $status;
    /**
     * If not set, the Division inherits the [Stores](ctp:api:type:Store) from a parent unit.
     * Set this to `Explicit` if you want to set the Stores explicitly in the `stores` field instead.
     */
    public \CommercetoolsSDK\Enums\StoreModeEnum $storeMode;
    /**
     * Sets the [Stores](ctp:api:type:Store) the Business Unit is associated with. Can only be set when `storeMode` is `Explicit`.
     * Defaults to empty for [Companies](ctp:api:type:BusinessUnitType) and not set for [Divisions](ctp:api:type:BusinessUnitType).
     *
     * If the Business Unit has Stores defined, then all of its [Carts](ctp:api:type:Cart), [Orders](ctp:api:type:Order), [Recurring Orders](ctp:api:type:RecurringOrder), [Quotes](ctp:api:type:Quote), [Quote Requests](ctp:api:type:QuoteRequest), or [Shopping Lists](ctp:api:type:ShoppingList) must belong to one of the Business Unit's Stores.
     *
     * If the Business Unit has no Stores, then all of its [Carts](ctp:api:type:Cart), [Orders](ctp:api:type:Order), [Recurring Orders](ctp:api:type:RecurringOrder), [Quotes](ctp:api:type:Quote), [Quote Requests](ctp:api:type:QuoteRequest), or [Shopping Lists](ctp:api:type:ShoppingList) must not belong to any Store.
     */
    public \CommercetoolsSDK\Collections\Store\ResourceIdentifierArray $stores;
    public \CommercetoolsSDK\Enums\Type\BusinessUnitEnum $unitType;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'addresses' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->addresses = new \CommercetoolsSDK\Collections\Base\AddressArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Base\Address::class)) : parent::assignMember($name, $value),
            'approvalRuleMode' => is_string($value) ? $this->approvalRuleMode = \CommercetoolsSDK\Enums\ApprovalRuleModeEnum::from($value) : parent::assignMember($name, $value),
            'associateMode' => is_string($value) ? $this->associateMode = \CommercetoolsSDK\Enums\ApprovalRuleModeEnum::from($value) : parent::assignMember($name, $value),
            'associates' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->associates = new \CommercetoolsSDK\Collections\AssociateDraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\AssociateDraft::class)) : parent::assignMember($name, $value),
            'billingAddresses' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\IntegerArray::class, 'int')) !== null ? $this->billingAddresses = $list : parent::assignMember($name, $value),
            'contactEmail' => is_string($value) ? $this->contactEmail = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'customerGroupAssignments' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->customerGroupAssignments = new \CommercetoolsSDK\Collections\Customer\GroupAssignmentDraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Customer\GroupAssignmentDraft::class)) : parent::assignMember($name, $value),
            'defaultBillingAddress' => is_int($value) ? $this->defaultBillingAddress = $value : parent::assignMember($name, $value),
            'defaultShippingAddress' => is_int($value) ? $this->defaultShippingAddress = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'shippingAddresses' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\IntegerArray::class, 'int')) !== null ? $this->shippingAddresses = $list : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = \CommercetoolsSDK\Enums\RuleStatusEnum::from($value) : parent::assignMember($name, $value),
            'storeMode' => is_string($value) ? $this->storeMode = \CommercetoolsSDK\Enums\StoreModeEnum::from($value) : parent::assignMember($name, $value),
            'unitType' => is_string($value) ? $this->unitType = \CommercetoolsSDK\Enums\Type\BusinessUnitEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
