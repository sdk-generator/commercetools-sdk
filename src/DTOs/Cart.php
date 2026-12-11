<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class Cart extends \CommercetoolsSDK\DTOs\Base\Resource
{
    public const array REQUIRED_FIELDS = [
        'cartState',
        'createdAt',
        'customLineItems',
        'directDiscounts',
        'discountCodes',
        'id',
        'inventoryMode',
        'itemShippingAddresses',
        'lastModifiedAt',
        'lineItems',
        'origin',
        'priceRoundingMode',
        'refusedGifts',
        'shipping',
        'shippingMode',
        'taxCalculationMode',
        'taxMode',
        'taxRoundingMode',
        'totalPrice',
        'version',
    ];

    protected const array VALIDATION = [
        'deleteDaysAfterLastModification' => [
            'minimum' => 1,
            'maximum' => 365250,
        ],
        'discountCodes' => [
            'maxItems' => 10,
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
    public \CommercetoolsSDK\DTOs\Address $billingAddress;
    public \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference $businessUnit;
    /**
     * Current status of the Cart.
     */
    public \CommercetoolsSDK\Enums\State\CartEnum $cartState;
    /**
     * Two-digit country code as per [ISO 3166-1 alpha-2](https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2).
     */
    public string $country;
    public \CommercetoolsSDK\DTOs\CreatedBy $createdBy;
    public \CommercetoolsSDK\DTOs\Custom\Fields $custom;
    /**
     * [Custom Line Items](ctp:api:type:CustomLineItems) added to the Cart.
     */
    public \CommercetoolsSDK\Collections\Custom\LineItemArray $customLineItems;
    /**
     * Email address of the Customer that the Cart belongs to.
     */
    public string $customerEmail;
    public \CommercetoolsSDK\DTOs\Customer\GroupReference $customerGroup;
    /**
     * `id` of the [Customer](ctp:api:type:Customer) that the Cart belongs to.
     */
    public string $customerId;
    /**
     * Number of days after the last modification before a Cart is deleted. Configured in [Project settings](ctp:api:type:CartsConfiguration).
     */
    public int $deleteDaysAfterLastModification {
        set {
            $this->assigning('deleteDaysAfterLastModification', $value);
            $this->deleteDaysAfterLastModification = $value;
        }
    }
    /**
     * Direct Discounts added to the Cart.
     *
     * If `directDiscountsIgnoreCartDiscounts` is `true`, a Cart that has `discountCodes` cannot have `directDiscounts`.
     */
    public \CommercetoolsSDK\Collections\DirectDiscountArray $directDiscounts;
    /**
     * - If `true`, only [Direct Discounts](ctp:api:type:DirectDiscount) apply to the Cart. Matching [Cart Discounts](ctp:api:type:CartDiscount) are ignored, and Discount Codes cannot be added.
     * - If `false`, Cart Discounts, Discount Codes, and Direct Discounts apply to the Cart.
     */
    public bool $directDiscountsIgnoreCartDiscounts;
    /**
     * Discount Codes applied to the Cart.
     *
     * If `directDiscountsIgnoreCartDiscounts` is `true`, a Cart that has `directDiscounts` cannot have `discountCodes`.
     */
    public \CommercetoolsSDK\Collections\Discount\CodeInfoArray $discountCodes {
        set {
            $this->assigning('discountCodes', $value);
            $this->discountCodes = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\Discount\OnTotalPrice $discountOnTotalPrice;
    public \CommercetoolsSDK\DTOs\Discount\TypeCombination $discountTypeCombination;
    /**
     * Determines freezing behavior when `cartState` is `Frozen`.
     */
    public \CommercetoolsSDK\Enums\FreezeStrategyEnum $freezeStrategy;
    /**
     * Indicates how stock quantities are tracked for Line Items in the Cart.
     */
    public \CommercetoolsSDK\Enums\InventoryModeEnum $inventoryMode;
    /**
     * Additional shipping addresses of the Cart as specified by [LineItems](ctp:api:type:LineItem) using the `shippingDetails` field.
     *
     * For Carts with `Single` [ShippingMode](ctp:api:type:ShippingMode): eligible Shipping Methods or applicable Tax Rates are determined by the address in `shippingAddress`, and not `itemShippingAddresses`.
     */
    public \CommercetoolsSDK\Collections\AddressArray $itemShippingAddresses;
    /**
     * User-defined unique identifier of the Cart.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
    /**
     * [Line Items](ctp:api:type:LineItems) added to the Cart.
     */
    public \CommercetoolsSDK\Collections\LineItemArray $lineItems;
    /**
     * String value specifying linguistic and regional preferences using the [IETF language tag format](https://en.wikipedia.org/wiki/IETF_language_tag), as described in [BCP 47](https://www.rfc-editor.org/info/bcp47/). The format combines language, script, and region using hyphen-separated subtags. For example: `en`, `en-US`, `zh-Hans-SG`.
     */
    public string $locale;
    public \CommercetoolsSDK\DTOs\Cart\Lock $lock;
    /**
     * Indicates how the Cart was created.
     */
    public \CommercetoolsSDK\Enums\OriginEnum $origin;
    public \CommercetoolsSDK\DTOs\Payment\Info $paymentInfo;
    /**
     * Indicates how the total prices on [LineItems](ctp:api:type:LineItem) and [CustomLineItems](ctp:api:type:CustomLineItem) are rounded when calculated. Configured in [Project settings](ctp:api:type:CartsConfiguration).
     */
    public \CommercetoolsSDK\Enums\RoundingModeEnum $priceRoundingMode;
    /**
     * User-defined identifier of a purchase order.
     *
     * It is typically set by the [Buyer](ctp:api:type:Buyer) or Merchant to track the purchase order during the [quote and order flow](/api/quotes-overview#intended-workflow).
     */
    public string $purchaseOrderNumber;
    public \CommercetoolsSDK\DTOs\RecurringPaymentConfiguration $recurringPaymentConfiguration;
    /**
     * Automatically set when a Line Item with `GiftLineItem` [LineItemMode](ctp:api:type:LineItemMode) is [removed](ctp:api:type:CartRemoveLineItemAction) from the Cart.
     */
    public \CommercetoolsSDK\Collections\Cart\DiscountReferenceArray $refusedGifts;
    /**
     * Shipping-related information of a Cart with `Multiple` [ShippingMode](ctp:api:type:ShippingMode). Updated automatically each time a new [Shipping Method is added](ctp:api:type:CartAddShippingMethodAction).
     */
    public \CommercetoolsSDK\Collections\ShippingArray $shipping;
    public \CommercetoolsSDK\DTOs\Address $shippingAddress;
    public \CommercetoolsSDK\DTOs\Custom\Fields $shippingCustomFields;
    public \CommercetoolsSDK\DTOs\ShippingInfo $shippingInfo;
    /**
     * User-defined unique identifier of the Shipping Method in a Cart with `Single` [ShippingMode](ctp:api:type:ShippingMode).
     */
    public string $shippingKey;
    /**
     * Indicates whether the Cart has one or multiple Shipping Methods.
     */
    public \CommercetoolsSDK\Enums\ShippingModeEnum $shippingMode;
    public \CommercetoolsSDK\DTOs\ShippingRateInput $shippingRateInput;
    public \CommercetoolsSDK\DTOs\Store\KeyReference $store;
    /**
     * Indicates how taxes are calculated when calculating taxes for `taxedPrice`.
     */
    public \CommercetoolsSDK\Enums\TaxCalculationModeEnum $taxCalculationMode;
    /**
     * Indicates how Tax Rates are set.
     */
    public \CommercetoolsSDK\Enums\TaxModeEnum $taxMode;
    /**
     * Indicates how monetary values are rounded when calculating taxes for `taxedPrice`. Configured in [Project settings](ctp:api:type:CartsConfiguration).
     */
    public \CommercetoolsSDK\Enums\RoundingModeEnum $taxRoundingMode;
    public \CommercetoolsSDK\DTOs\Taxed\Price $taxedPrice;
    public \CommercetoolsSDK\DTOs\Taxed\Price $taxedShippingPrice;
    /**
     * Sum of all [LineItem](ctp:api:type:LineItem) quantities, excluding [CustomLineItems](ctp:api:type:CustomLineItem). Only present when the Cart has at least one LineItem.
     * Format: int64
     */
    public int $totalLineItemQuantity;
    public \CommercetoolsSDK\DTOs\CentPrecisionMoney $totalPrice;
    /**
     * Warnings about the processing of a request.
     */
    public \CommercetoolsSDK\Collections\WarningObjectArray $warnings;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'anonymousId' => is_string($value) ? $this->anonymousId = $value : parent::assignMember($name, $value),
            'businessUnit' => $value instanceof \stdClass ? $this->businessUnit = new \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference($value) : parent::assignMember($name, $value),
            'cartState' => is_string($value) ? $this->cartState = \CommercetoolsSDK\Enums\State\CartEnum::from($value) : parent::assignMember($name, $value),
            'country' => is_string($value) ? $this->country = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'customLineItems' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->customLineItems = new \CommercetoolsSDK\Collections\Custom\LineItemArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Custom\LineItem::class)) : parent::assignMember($name, $value),
            'customerEmail' => is_string($value) ? $this->customerEmail = $value : parent::assignMember($name, $value),
            'customerId' => is_string($value) ? $this->customerId = $value : parent::assignMember($name, $value),
            'deleteDaysAfterLastModification' => is_int($value) ? $this->deleteDaysAfterLastModification = $value : parent::assignMember($name, $value),
            'directDiscounts' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->directDiscounts = new \CommercetoolsSDK\Collections\DirectDiscountArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\DirectDiscount::class)) : parent::assignMember($name, $value),
            'directDiscountsIgnoreCartDiscounts' => is_bool($value) ? $this->directDiscountsIgnoreCartDiscounts = $value : parent::assignMember($name, $value),
            'discountCodes' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->discountCodes = new \CommercetoolsSDK\Collections\Discount\CodeInfoArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Discount\CodeInfo::class)) : parent::assignMember($name, $value),
            'discountOnTotalPrice' => $value instanceof \stdClass ? $this->discountOnTotalPrice = new \CommercetoolsSDK\DTOs\Discount\OnTotalPrice($value) : parent::assignMember($name, $value),
            'discountTypeCombination' => $value instanceof \stdClass ? $this->discountTypeCombination = new \CommercetoolsSDK\DTOs\Discount\TypeCombination($value) : parent::assignMember($name, $value),
            'freezeStrategy' => is_string($value) ? $this->freezeStrategy = \CommercetoolsSDK\Enums\FreezeStrategyEnum::from($value) : parent::assignMember($name, $value),
            'inventoryMode' => is_string($value) ? $this->inventoryMode = \CommercetoolsSDK\Enums\InventoryModeEnum::from($value) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'lineItems' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->lineItems = new \CommercetoolsSDK\Collections\LineItemArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\LineItem::class)) : parent::assignMember($name, $value),
            'locale' => is_string($value) ? $this->locale = $value : parent::assignMember($name, $value),
            'lock' => $value instanceof \stdClass ? $this->lock = new \CommercetoolsSDK\DTOs\Cart\Lock($value) : parent::assignMember($name, $value),
            'origin' => is_string($value) ? $this->origin = \CommercetoolsSDK\Enums\OriginEnum::from($value) : parent::assignMember($name, $value),
            'paymentInfo' => $value instanceof \stdClass ? $this->paymentInfo = new \CommercetoolsSDK\DTOs\Payment\Info($value) : parent::assignMember($name, $value),
            'priceRoundingMode' => is_string($value) ? $this->priceRoundingMode = \CommercetoolsSDK\Enums\RoundingModeEnum::from($value) : parent::assignMember($name, $value),
            'purchaseOrderNumber' => is_string($value) ? $this->purchaseOrderNumber = $value : parent::assignMember($name, $value),
            'recurringPaymentConfiguration' => $value instanceof \stdClass ? $this->recurringPaymentConfiguration = new \CommercetoolsSDK\DTOs\RecurringPaymentConfiguration($value) : parent::assignMember($name, $value),
            'shipping' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->shipping = new \CommercetoolsSDK\Collections\ShippingArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Shipping::class)) : parent::assignMember($name, $value),
            'shippingCustomFields' => $value instanceof \stdClass ? $this->shippingCustomFields = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'shippingInfo' => $value instanceof \stdClass ? $this->shippingInfo = new \CommercetoolsSDK\DTOs\ShippingInfo($value) : parent::assignMember($name, $value),
            'shippingKey' => is_string($value) ? $this->shippingKey = $value : parent::assignMember($name, $value),
            'shippingMode' => is_string($value) ? $this->shippingMode = \CommercetoolsSDK\Enums\ShippingModeEnum::from($value) : parent::assignMember($name, $value),
            'store' => $value instanceof \stdClass ? $this->store = new \CommercetoolsSDK\DTOs\Store\KeyReference($value) : parent::assignMember($name, $value),
            'taxCalculationMode' => is_string($value) ? $this->taxCalculationMode = \CommercetoolsSDK\Enums\TaxCalculationModeEnum::from($value) : parent::assignMember($name, $value),
            'taxMode' => is_string($value) ? $this->taxMode = \CommercetoolsSDK\Enums\TaxModeEnum::from($value) : parent::assignMember($name, $value),
            'taxRoundingMode' => is_string($value) ? $this->taxRoundingMode = \CommercetoolsSDK\Enums\RoundingModeEnum::from($value) : parent::assignMember($name, $value),
            'taxedPrice' => $value instanceof \stdClass ? $this->taxedPrice = new \CommercetoolsSDK\DTOs\Taxed\Price($value) : parent::assignMember($name, $value),
            'taxedShippingPrice' => $value instanceof \stdClass ? $this->taxedShippingPrice = new \CommercetoolsSDK\DTOs\Taxed\Price($value) : parent::assignMember($name, $value),
            'totalLineItemQuantity' => is_int($value) ? $this->totalLineItemQuantity = $value : parent::assignMember($name, $value),
            'totalPrice' => $value instanceof \stdClass ? $this->totalPrice = new \CommercetoolsSDK\DTOs\CentPrecisionMoney($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
