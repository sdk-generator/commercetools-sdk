<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

/**
 * The `customerId` is determined by a [password flow token](/api/authorization#password-flow) and
 * automatically set on the resulting [Cart](ctp:api:type:Cart).
 * The `anonymousId` is determined by a [token for an anonymous session](ctp:api:type:AnonymousSession) and
 * automatically set on the resulting [Cart](ctp:api:type:Cart).
 */
final class CartDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'currency',
    ];

    protected const array VALIDATION = [
        'deleteDaysAfterLastModification' => [
            'minimum' => 1,
            'maximum' => 365250,
        ],
    ];

    public \CommercetoolsSDK\DTOs\Base\Address $billingAddress;
    public \CommercetoolsSDK\DTOs\BusinessUnit\ResourceIdentifier $businessUnit;
    /**
     * Two-digit country code as per [ISO 3166-1 alpha-2](https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2).
     */
    public string $country;
    /**
     * A currency code compliant with [ISO 4217](https://en.wikipedia.org/wiki/ISO_4217) or a [non-standard currency](ctp:api:type:NonStandardCurrency).
     */
    public string $currency;
    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    /**
     * Email address of the Customer the Cart belongs to.
     */
    public string $customerEmail;
    /**
     * Number of days after the last modification before a Cart is deleted.
     * If not provided, the default value for this field configured in [Project settings](ctp:api:type:CartsConfiguration) is assigned.
     *
     * Create a [ChangeSubscription](ctp:api:type:ChangeSubscription) for Carts to receive a [ResourceDeletedDeliveryPayload](ctp:api:type:ResourceDeletedDeliveryPayload) upon deletion of the Cart.
     * Format: int64
     */
    public int $deleteDaysAfterLastModification {
        set {
            $this->assigning('deleteDaysAfterLastModification', $value);
            $this->deleteDaysAfterLastModification = $value;
        }
    }
    /**
     * `code` of the existing [DiscountCodes](ctp:api:type:DiscountCode) to add to the Cart.
     */
    public \TypedArray\StringArray $discountCodes;
    /**
     * Determines how stock quantities are tracked for Line Items in the Cart.
     */
    public \CommercetoolsSDK\Enums\InventoryModeEnum $inventoryMode;
    /**
     * Multiple shipping addresses of the Cart. Each address must contain a `key` that is unique in this Cart.
     * The keys are used by [LineItems](ctp:api:type:LineItem) to reference these addresses under their `shippingDetails`.
     *
     * Eligible Shipping Methods or applicable Tax Rates are determined by the [Cart](ctp:api:type:Cart) `shippingAddress`, and not `itemShippingAddresses`.
     */
    public \CommercetoolsSDK\Collections\Base\AddressArray $itemShippingAddresses;
    /**
     * [Line Items](ctp:api:type:LineItems) to add to the Cart.
     */
    public \CommercetoolsSDK\Collections\My\LineItemDraftArray $lineItems;
    /**
     * String value specifying linguistic and regional preferences using the [IETF language tag format](https://en.wikipedia.org/wiki/IETF_language_tag), as described in [BCP 47](https://www.rfc-editor.org/info/bcp47/). The format combines language, script, and region using hyphen-separated subtags. For example: `en`, `en-US`, `zh-Hans-SG`.
     */
    public string $locale;
    public \CommercetoolsSDK\DTOs\Base\Address $shippingAddress;
    public \CommercetoolsSDK\DTOs\ShippingMethod\ResourceIdentifier $shippingMethod;
    /**
     * - If set to `Single`, only a single Shipping Method can be added to the Cart.
     * - If set to `Multiple`, multiple Shipping Methods can be added to the Cart.
     */
    public \CommercetoolsSDK\Enums\ShippingModeEnum $shippingMode;
    public \CommercetoolsSDK\DTOs\Store\ResourceIdentifier $store;
    /**
     * Determines how Tax Rates are set. The `Disabled` TaxMode **cannot** be set.
     */
    public \CommercetoolsSDK\Enums\TaxModeEnum $taxMode;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'billingAddress' => $value instanceof \stdClass ? $this->billingAddress = new \CommercetoolsSDK\DTOs\Base\Address($value) : parent::assignMember($name, $value),
            'country' => is_string($value) ? $this->country = $value : parent::assignMember($name, $value),
            'currency' => is_string($value) ? $this->currency = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'customerEmail' => is_string($value) ? $this->customerEmail = $value : parent::assignMember($name, $value),
            'deleteDaysAfterLastModification' => is_int($value) ? $this->deleteDaysAfterLastModification = $value : parent::assignMember($name, $value),
            'discountCodes' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->discountCodes = $list : parent::assignMember($name, $value),
            'inventoryMode' => is_string($value) ? $this->inventoryMode = \CommercetoolsSDK\Enums\InventoryModeEnum::from($value) : parent::assignMember($name, $value),
            'itemShippingAddresses' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->itemShippingAddresses = new \CommercetoolsSDK\Collections\Base\AddressArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Base\Address::class)) : parent::assignMember($name, $value),
            'lineItems' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->lineItems = new \CommercetoolsSDK\Collections\My\LineItemDraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\My\LineItemDraft::class)) : parent::assignMember($name, $value),
            'locale' => is_string($value) ? $this->locale = $value : parent::assignMember($name, $value),
            'shippingAddress' => $value instanceof \stdClass ? $this->shippingAddress = new \CommercetoolsSDK\DTOs\Base\Address($value) : parent::assignMember($name, $value),
            'shippingMode' => is_string($value) ? $this->shippingMode = \CommercetoolsSDK\Enums\ShippingModeEnum::from($value) : parent::assignMember($name, $value),
            'taxMode' => is_string($value) ? $this->taxMode = \CommercetoolsSDK\Enums\TaxModeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
