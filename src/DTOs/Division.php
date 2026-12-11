<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Business Unit type to model divisions that are part of the [Company](ctp:api:type:Company) or a higher-order Division.
 * Contains specific fields and values that differentiate a Division from the generic [BusinessUnit](ctp:api:type:BusinessUnit).
 */
final class Division extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'addresses',
        'approvalRuleMode',
        'associateMode',
        'associates',
        'billingAddressIds',
        'createdAt',
        'id',
        'key',
        'lastModifiedAt',
        'name',
        'parentUnit',
        'shippingAddressIds',
        'status',
        'storeMode',
        'topLevelUnit',
        'unitType',
        'version',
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
    public \CommercetoolsSDK\Collections\AddressArray $addresses;
    /**
     * Determines whether a Business Unit can inherit Approval Rules from a parent.
     */
    public \CommercetoolsSDK\Enums\ApprovalRuleModeEnum $approvalRuleMode;
    /**
     * Determines whether the Division can inherit Associates from a parent.
     */
    public \CommercetoolsSDK\Enums\ApprovalRuleModeEnum $associateMode;
    /**
     * Associates that are part of the Business Unit in specific [roles](ctp:api:type:AssociateRole).
     */
    public \CommercetoolsSDK\Collections\AssociateArray $associates {
        set {
            $this->assigning('associates', $value);
            $this->associates = $value;
        }
    }
    /**
     * Unique identifiers of addresses used as billing addresses.
     */
    public \TypedArray\StringArray $billingAddressIds;
    /**
     * Email address of the Business Unit.
     */
    public string $contactEmail;
    /**
     * Format: date-time
     */
    public string $createdAt;
    public \CommercetoolsSDK\DTOs\CreatedBy $createdBy;
    public \CommercetoolsSDK\DTOs\Custom\Fields $custom;
    /**
     * Customer Groups assigned to the Business Unit.
     *
     * They are considered during [line Item price selection](/api/pricing-and-discounts-apis-overview#line-item-price-selection), if provided (non-null).
     */
    public \CommercetoolsSDK\Collections\Customer\GroupAssignmentArray $customerGroupAssignments;
    /**
     * Unique identifier of the address used as the default billing address.
     */
    public string $defaultBillingAddressId;
    /**
     * Unique identifier of the address used as the default shipping address.
     */
    public string $defaultShippingAddressId;
    public string $id;
    /**
     * Associates that are inherited from a parent Business Unit. The value of this field is [eventually consistent](/api/general-concepts#eventual-consistency) and is only present when the `associateMode` is set to `ExplicitAndFromParent`.
     */
    public \CommercetoolsSDK\Collections\InheritedAssociateArray $inheritedAssociates;
    /**
     * Stores that are inherited from a parent Business Unit. The value of this field is [eventually consistent](/api/general-concepts#eventual-consistency) and is only present when the `storeMode` is set to `FromParent`.
     */
    public \CommercetoolsSDK\Collections\Store\KeyReferenceArray $inheritedStores;
    /**
     * User-defined unique and immutable identifier of the Business Unit.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    /**
     * Format: date-time
     */
    public string $lastModifiedAt;
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
    /**
     * Name of the Business Unit.
     */
    public string $name;
    public \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference $parentUnit;
    /**
     * Unique identifiers of addresses used as shipping addresses.
     */
    public \TypedArray\StringArray $shippingAddressIds;
    public \CommercetoolsSDK\Enums\RuleStatusEnum $status;
    /**
     * Defines whether the Stores of the Division are set explicitly or inherited from a parent Business Unit.
     */
    public \CommercetoolsSDK\Enums\StoreModeEnum $storeMode;
    /**
     * References to [Stores](ctp:api:type:Store) the Business Unit is associated with. Only present when `storeMode` is `Explicit`.
     *
     * If the Business Unit has Stores defined, then all of its [Carts](ctp:api:type:Cart), [Orders](ctp:api:type:Order), [Recurring Orders](ctp:api:type:RecurringOrder), [Quotes](ctp:api:type:Quote), [Quote Requests](ctp:api:type:QuoteRequest), or [Shopping Lists](ctp:api:type:ShoppingList) must belong to one of the Business Unit's Stores.
     *
     * If the Business Unit has no Stores, then all of its [Carts](ctp:api:type:Cart), [Orders](ctp:api:type:Order), [Recurring Orders](ctp:api:type:RecurringOrder), [Quotes](ctp:api:type:Quote), [Quote Requests](ctp:api:type:QuoteRequest), or [Shopping Lists](ctp:api:type:ShoppingList) must not belong to any Store.
     */
    public \CommercetoolsSDK\Collections\Store\KeyReferenceArray $stores;
    public \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference $topLevelUnit;
    public \CommercetoolsSDK\Enums\Type\BusinessUnitEnum $unitType;
    /**
     * Format: int64
     */
    public int $version;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'approvalRuleMode' => is_string($value) ? $this->approvalRuleMode = \CommercetoolsSDK\Enums\ApprovalRuleModeEnum::from($value) : parent::assignMember($name, $value),
            'associateMode' => is_string($value) ? $this->associateMode = \CommercetoolsSDK\Enums\ApprovalRuleModeEnum::from($value) : parent::assignMember($name, $value),
            'associates' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->associates = new \CommercetoolsSDK\Collections\AssociateArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Associate::class)) : parent::assignMember($name, $value),
            'billingAddressIds' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->billingAddressIds = $list : parent::assignMember($name, $value),
            'contactEmail' => is_string($value) ? $this->contactEmail = $value : parent::assignMember($name, $value),
            'createdAt' => is_string($value) ? $this->createdAt = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'customerGroupAssignments' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->customerGroupAssignments = new \CommercetoolsSDK\Collections\Customer\GroupAssignmentArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Customer\GroupAssignment::class)) : parent::assignMember($name, $value),
            'defaultBillingAddressId' => is_string($value) ? $this->defaultBillingAddressId = $value : parent::assignMember($name, $value),
            'defaultShippingAddressId' => is_string($value) ? $this->defaultShippingAddressId = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'inheritedAssociates' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->inheritedAssociates = new \CommercetoolsSDK\Collections\InheritedAssociateArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\InheritedAssociate::class)) : parent::assignMember($name, $value),
            'inheritedStores' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->inheritedStores = new \CommercetoolsSDK\Collections\Store\KeyReferenceArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Store\KeyReference::class)) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'lastModifiedAt' => is_string($value) ? $this->lastModifiedAt = $value : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'parentUnit' => $value instanceof \stdClass ? $this->parentUnit = new \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference($value) : parent::assignMember($name, $value),
            'shippingAddressIds' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->shippingAddressIds = $list : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = \CommercetoolsSDK\Enums\RuleStatusEnum::from($value) : parent::assignMember($name, $value),
            'storeMode' => is_string($value) ? $this->storeMode = \CommercetoolsSDK\Enums\StoreModeEnum::from($value) : parent::assignMember($name, $value),
            'stores' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->stores = new \CommercetoolsSDK\Collections\Store\KeyReferenceArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Store\KeyReference::class)) : parent::assignMember($name, $value),
            'topLevelUnit' => $value instanceof \stdClass ? $this->topLevelUnit = new \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference($value) : parent::assignMember($name, $value),
            'unitType' => is_string($value) ? $this->unitType = \CommercetoolsSDK\Enums\Type\BusinessUnitEnum::from($value) : parent::assignMember($name, $value),
            'version' => is_int($value) ? $this->version = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
