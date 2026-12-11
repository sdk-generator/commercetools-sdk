<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class Draft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'currency',
    ];

    protected const array VALIDATION = [
        'deleteDaysAfterLastModification' => [
            'minimum' => 1,
            'maximum' => 365250,
        ],
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    /**
     * [Anonymous session](ctp:api:type:AnonymousSession) associated with the Cart.
     */
    public string $anonymousId;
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
     * [Custom Line Items](ctp:api:type:CustomLineItems) to add to the Cart.
     */
    public \CommercetoolsSDK\Collections\Custom\LineItemDraftArray $customLineItems;
    /**
     * Custom Shipping Methods for a Cart with `Multiple` [ShippingMode](ctp:api:type:ShippingMode).
     */
    public \CommercetoolsSDK\Collections\Custom\ShippingDraftArray $customShipping;
    /**
     * Email address of the Customer that the Cart belongs to.
     */
    public string $customerEmail;
    public \CommercetoolsSDK\DTOs\Customer\GroupResourceIdentifier $customerGroup;
    /**
     * `id` of the [Customer](ctp:api:type:Customer) that the Cart belongs to.
     */
    public string $customerId;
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
     * - If set to `true`, only [Direct Discounts](ctp:api:type:DirectDiscount) apply to the Cart. Matching [Cart Discounts](ctp:api:type:CartDiscount) are ignored, and Discount Codes cannot be added.
     * - If set to `false`, Cart Discounts, Discount Codes, and Direct Discounts apply to the Cart.
     */
    public bool $directDiscountsIgnoreCartDiscounts;
    /**
     * `code` of the existing [DiscountCodes](ctp:api:type:DiscountCode) to add to the Cart.
     */
    public \TypedArray\StringArray $discountCodes;
    public \CommercetoolsSDK\DTOs\External\TaxRateDraft $externalTaxRateForShippingMethod;
    /**
     * Determines how stock quantities are tracked for Line Items in the Cart.
     */
    public \CommercetoolsSDK\Enums\InventoryModeEnum $inventoryMode;
    /**
     * Multiple shipping addresses of the Cart. Each address must contain a `key` that is unique in this Cart.
     * The keys are used by [LineItems](ctp:api:type:LineItem) to reference these addresses under their `shippingDetails`.
     *
     * For Carts with `Single` [ShippingMode](ctp:api:type:ShippingMode): eligible Shipping Methods or applicable Tax Rates are determined by the address `shippingAddress`, and not `itemShippingAddresses`.
     */
    public \CommercetoolsSDK\Collections\Base\AddressArray $itemShippingAddresses;
    /**
     * User-defined unique identifier for the Cart.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    /**
     * [Line Items](ctp:api:type:LineItems) to add to the Cart.
     */
    public \CommercetoolsSDK\Collections\LineItem\DraftArray $lineItems;
    /**
     * String value specifying linguistic and regional preferences using the [IETF language tag format](https://en.wikipedia.org/wiki/IETF_language_tag), as described in [BCP 47](https://www.rfc-editor.org/info/bcp47/). The format combines language, script, and region using hyphen-separated subtags. For example: `en`, `en-US`, `zh-Hans-SG`.
     */
    public string $locale;
    /**
     * Indicates how the Cart was created.
     */
    public \CommercetoolsSDK\Enums\OriginEnum $origin;
    public \CommercetoolsSDK\Enums\RoundingModeEnum $priceRoundingMode;
    /**
     * User-defined identifier of a purchase order.
     *
     * It is typically set by the [Buyer](ctp:api:type:Buyer) or Merchant to track the purchase order during the [quote and order flow](/api/quotes-overview#intended-workflow).
     */
    public string $purchaseOrderNumber;
    /**
     * Shipping Methods for a Cart with `Multiple` [ShippingMode](ctp:api:type:ShippingMode).
     */
    public \CommercetoolsSDK\Collections\ShippingDraftArray $shipping;
    public \CommercetoolsSDK\DTOs\Base\Address $shippingAddress;
    public \CommercetoolsSDK\DTOs\ShippingMethod\ResourceIdentifier $shippingMethod;
    /**
     * - If set to `Single`, only a single Shipping Method can be added to the Cart.
     * - If set to `Multiple`, multiple Shipping Methods can be added to the Cart.
     */
    public \CommercetoolsSDK\Enums\ShippingModeEnum $shippingMode;
    public \CommercetoolsSDK\DTOs\ShippingRateInputDraft $shippingRateInput;
    public \CommercetoolsSDK\DTOs\Store\ResourceIdentifier $store;
    /**
     * Determines how taxes are calculated for `taxedPrice`.
     */
    public \CommercetoolsSDK\Enums\TaxCalculationModeEnum $taxCalculationMode;
    /**
     * Determines how Tax Rates are set.
     */
    public \CommercetoolsSDK\Enums\TaxModeEnum $taxMode;
    /**
     * Determines how monetary values are rounded when calculating taxes for `taxedPrice`. If not set, the [default value](ctp:api:type:CartsConfiguration) configured in the [Project](ctp:api:type:Project) is used.
     */
    public \CommercetoolsSDK\Enums\RoundingModeEnum $taxRoundingMode;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'anonymousId' => is_string($value) ? $this->anonymousId = $value : parent::assignMember($name, $value),
            'billingAddress' => $value instanceof \stdClass ? $this->billingAddress = new \CommercetoolsSDK\DTOs\Base\Address($value) : parent::assignMember($name, $value),
            'country' => is_string($value) ? $this->country = $value : parent::assignMember($name, $value),
            'currency' => is_string($value) ? $this->currency = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'customLineItems' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->customLineItems = new \CommercetoolsSDK\Collections\Custom\LineItemDraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Custom\LineItemDraft::class)) : parent::assignMember($name, $value),
            'customShipping' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->customShipping = new \CommercetoolsSDK\Collections\Custom\ShippingDraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Custom\ShippingDraft::class)) : parent::assignMember($name, $value),
            'customerEmail' => is_string($value) ? $this->customerEmail = $value : parent::assignMember($name, $value),
            'customerId' => is_string($value) ? $this->customerId = $value : parent::assignMember($name, $value),
            'deleteDaysAfterLastModification' => is_int($value) ? $this->deleteDaysAfterLastModification = $value : parent::assignMember($name, $value),
            'directDiscountsIgnoreCartDiscounts' => is_bool($value) ? $this->directDiscountsIgnoreCartDiscounts = $value : parent::assignMember($name, $value),
            'discountCodes' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->discountCodes = $list : parent::assignMember($name, $value),
            'externalTaxRateForShippingMethod' => $value instanceof \stdClass ? $this->externalTaxRateForShippingMethod = new \CommercetoolsSDK\DTOs\External\TaxRateDraft($value) : parent::assignMember($name, $value),
            'inventoryMode' => is_string($value) ? $this->inventoryMode = \CommercetoolsSDK\Enums\InventoryModeEnum::from($value) : parent::assignMember($name, $value),
            'itemShippingAddresses' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->itemShippingAddresses = new \CommercetoolsSDK\Collections\Base\AddressArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Base\Address::class)) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'lineItems' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->lineItems = new \CommercetoolsSDK\Collections\LineItem\DraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\LineItem\Draft::class)) : parent::assignMember($name, $value),
            'locale' => is_string($value) ? $this->locale = $value : parent::assignMember($name, $value),
            'origin' => is_string($value) ? $this->origin = \CommercetoolsSDK\Enums\OriginEnum::from($value) : parent::assignMember($name, $value),
            'priceRoundingMode' => is_string($value) ? $this->priceRoundingMode = \CommercetoolsSDK\Enums\RoundingModeEnum::from($value) : parent::assignMember($name, $value),
            'purchaseOrderNumber' => is_string($value) ? $this->purchaseOrderNumber = $value : parent::assignMember($name, $value),
            'shipping' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->shipping = new \CommercetoolsSDK\Collections\ShippingDraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\ShippingDraft::class)) : parent::assignMember($name, $value),
            'shippingAddress' => $value instanceof \stdClass ? $this->shippingAddress = new \CommercetoolsSDK\DTOs\Base\Address($value) : parent::assignMember($name, $value),
            'shippingMode' => is_string($value) ? $this->shippingMode = \CommercetoolsSDK\Enums\ShippingModeEnum::from($value) : parent::assignMember($name, $value),
            'taxCalculationMode' => is_string($value) ? $this->taxCalculationMode = \CommercetoolsSDK\Enums\TaxCalculationModeEnum::from($value) : parent::assignMember($name, $value),
            'taxMode' => is_string($value) ? $this->taxMode = \CommercetoolsSDK\Enums\TaxModeEnum::from($value) : parent::assignMember($name, $value),
            'taxRoundingMode' => is_string($value) ? $this->taxRoundingMode = \CommercetoolsSDK\Enums\RoundingModeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
