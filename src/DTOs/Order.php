<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class Order extends \CommercetoolsSDK\DTOs\Base\Resource
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'customLineItems',
        'id',
        'lastModifiedAt',
        'lineItems',
        'orderState',
        'origin',
        'refusedGifts',
        'shipping',
        'shippingMode',
        'syncInfo',
        'totalPrice',
        'version',
    ];

    /**
     * [Anonymous session](ctp:api:type:AnonymousSession) associated with the Order.
     */
    public string $anonymousId;
    public \CommercetoolsSDK\DTOs\Address $billingAddress;
    public \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference $businessUnit;
    public \CommercetoolsSDK\DTOs\Cart\Reference $cart;
    /**
     * User-defined date and time (UTC) of the Order.
     * Present only on an Order created using [Order Import](ctp:api:endpoint:/{projectKey}/orders/import:POST).
     * Format: date-time
     */
    public string $completedAt;
    /**
     * Two-digit country code as per [ISO 3166-1 alpha-2](https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2).
     */
    public string $country;
    public \CommercetoolsSDK\DTOs\CreatedBy $createdBy;
    public \CommercetoolsSDK\DTOs\Custom\Fields $custom;
    /**
     * [Custom Line Items](ctp:api:type:CustomLineItems) that are part of the Order.
     */
    public \CommercetoolsSDK\Collections\Custom\LineItemArray $customLineItems;
    /**
     * Email address of the Customer that the Order belongs to.
     */
    public string $customerEmail;
    public \CommercetoolsSDK\DTOs\Customer\GroupReference $customerGroup;
    /**
     * `id` of the [Customer](ctp:api:type:Customer) that the Order belongs to.
     */
    public string $customerId;
    /**
     * Direct Discounts added to the Order.
     *
     * If `directDiscountsIgnoreCartDiscounts` is `true`, an Order that has `discountCodes` cannot have `directDiscounts`.
     */
    public \CommercetoolsSDK\Collections\DirectDiscountArray $directDiscounts;
    /**
     * - If `true`, only [Direct Discounts](ctp:api:type:DirectDiscount) apply to the Order. Matching [Cart Discounts](ctp:api:type:CartDiscount) are ignored, and Discount Codes cannot be added.
     * - If `false`, Cart Discounts, Discount Codes, and Direct Discounts apply to the Order.
     */
    public bool $directDiscountsIgnoreCartDiscounts;
    /**
     * Discount Codes added to the Order.
     *
     * If `directDiscountsIgnoreCartDiscounts` is `true`, an Order that has `directDiscounts` cannot have `discountCodes`.
     */
    public \CommercetoolsSDK\Collections\Discount\CodeInfoArray $discountCodes;
    public \CommercetoolsSDK\DTOs\Discount\OnTotalPrice $discountOnTotalPrice;
    public \CommercetoolsSDK\DTOs\Discount\TypeCombination $discountTypeCombination;
    /**
     * Indicates how stock quantities are tracked for Line Items in the Order.
     */
    public \CommercetoolsSDK\Enums\InventoryModeEnum $inventoryMode;
    /**
     * Additional shipping addresses of the Order as specified by [LineItems](ctp:api:type:LineItem) using the `shippingDetails` field.
     * Eligible Shipping Methods or applicable Tax Rates are determined by the address in `shippingAddress`, and not `itemShippingAddresses`.
     */
    public \CommercetoolsSDK\Collections\AddressArray $itemShippingAddresses;
    /**
     * Internal-only field.
     * Format: int64
     */
    public int $lastMessageSequenceNumber;
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
    /**
     * [Line Items](ctp:api:type:LineItems) that are part of the Order.
     */
    public \CommercetoolsSDK\Collections\LineItemArray $lineItems;
    /**
     * String value specifying linguistic and regional preferences using the [IETF language tag format](https://en.wikipedia.org/wiki/IETF_language_tag), as described in [BCP 47](https://www.rfc-editor.org/info/bcp47/). The format combines language, script, and region using hyphen-separated subtags. For example: `en`, `en-US`, `zh-Hans-SG`.
     */
    public string $locale;
    /**
     * User-defined identifier of the Order that is unique across a Project.
     */
    public string $orderNumber;
    public \CommercetoolsSDK\Enums\State\OrderEnum $orderState;
    /**
     * Indicates the origin of the Cart from which the Order was created.
     */
    public \CommercetoolsSDK\Enums\OriginEnum $origin;
    public \CommercetoolsSDK\DTOs\Payment\Info $paymentInfo;
    public \CommercetoolsSDK\Enums\State\PaymentEnum $paymentState;
    /**
     * Indicates how the total prices on [LineItems](ctp:api:type:LineItem) and [CustomLineItems](ctp:api:type:CustomLineItem) are rounded when calculated.
     */
    public \CommercetoolsSDK\Enums\RoundingModeEnum $priceRoundingMode;
    /**
     * User-defined identifier of a purchase Order.
     *
     * It is typically set by the [Buyer](ctp:api:type:Buyer) and can be used with [Quotes](/quotes-overview) to track the purchase Order during the [quote and order flow](/api/quotes-overview#intended-workflow).
     */
    public string $purchaseOrderNumber;
    public \CommercetoolsSDK\DTOs\Quote\Reference $quote;
    public \CommercetoolsSDK\DTOs\RecurringOrder\Reference $recurringOrder;
    /**
     * Automatically set when a Line Item with `GiftLineItem` [LineItemMode](ctp:api:type:LineItemMode) is [removed](ctp:api:type:StagedOrderRemoveLineItemAction) from the Order.
     */
    public \CommercetoolsSDK\Collections\Cart\DiscountReferenceArray $refusedGifts;
    /**
     * Contains information regarding the returns associated with the Order.
     */
    public \CommercetoolsSDK\Collections\ReturnInfoArray $returnInfo;
    public \CommercetoolsSDK\Enums\ShipmentStateEnum $shipmentState;
    /**
     * Shipping-related information for `Multiple` [ShippingMode](ctp:api:type:ShippingMode).
     * Updated automatically each time a new [Shipping Method is added](ctp:api:type:CartAddShippingMethodAction).
     */
    public \CommercetoolsSDK\Collections\ShippingArray $shipping;
    public \CommercetoolsSDK\DTOs\Address $shippingAddress;
    public \CommercetoolsSDK\DTOs\Custom\Fields $shippingCustomFields;
    public \CommercetoolsSDK\DTOs\ShippingInfo $shippingInfo;
    /**
     * `key` of the [ShippingMethod](ctp:api:type:ShippingMethod) for `Single` [ShippingMode](ctp:api:type:ShippingMode).
     */
    public string $shippingKey;
    /**
     * Indicates whether there can be one or multiple Shipping Methods.
     */
    public \CommercetoolsSDK\Enums\ShippingModeEnum $shippingMode;
    public \CommercetoolsSDK\DTOs\ShippingRateInput $shippingRateInput;
    public \CommercetoolsSDK\DTOs\State\Reference $state;
    public \CommercetoolsSDK\DTOs\Store\KeyReference $store;
    /**
     * Contains synchronization activity information of the Order (like export or import).
     * Can only be set with [Update SyncInfo](ctp:api:type:OrderUpdateSyncInfoAction) update action.
     */
    public \CommercetoolsSDK\Collections\SyncInfoArray $syncInfo;
    /**
     * Indicates how taxes are calculated when calculating taxes for `taxedPrice`.
     */
    public \CommercetoolsSDK\Enums\TaxCalculationModeEnum $taxCalculationMode;
    /**
     * Indicates how Tax Rates are set.
     */
    public \CommercetoolsSDK\Enums\TaxModeEnum $taxMode;
    /**
     * Indicates how monetary values are rounded when calculating taxes for `taxedPrice`.
     */
    public \CommercetoolsSDK\Enums\RoundingModeEnum $taxRoundingMode;
    public \CommercetoolsSDK\DTOs\Taxed\Price $taxedPrice;
    public \CommercetoolsSDK\DTOs\Taxed\Price $taxedShippingPrice;
    public \CommercetoolsSDK\DTOs\CentPrecisionMoney $totalPrice;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'anonymousId' => is_string($value) ? $this->anonymousId = $value : parent::assignMember($name, $value),
            'businessUnit' => $value instanceof \stdClass ? $this->businessUnit = new \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference($value) : parent::assignMember($name, $value),
            'completedAt' => is_string($value) ? $this->completedAt = $value : parent::assignMember($name, $value),
            'country' => is_string($value) ? $this->country = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'customLineItems' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->customLineItems = new \CommercetoolsSDK\Collections\Custom\LineItemArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Custom\LineItem::class)) : parent::assignMember($name, $value),
            'customerEmail' => is_string($value) ? $this->customerEmail = $value : parent::assignMember($name, $value),
            'customerId' => is_string($value) ? $this->customerId = $value : parent::assignMember($name, $value),
            'directDiscounts' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->directDiscounts = new \CommercetoolsSDK\Collections\DirectDiscountArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\DirectDiscount::class)) : parent::assignMember($name, $value),
            'directDiscountsIgnoreCartDiscounts' => is_bool($value) ? $this->directDiscountsIgnoreCartDiscounts = $value : parent::assignMember($name, $value),
            'discountCodes' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->discountCodes = new \CommercetoolsSDK\Collections\Discount\CodeInfoArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Discount\CodeInfo::class)) : parent::assignMember($name, $value),
            'discountOnTotalPrice' => $value instanceof \stdClass ? $this->discountOnTotalPrice = new \CommercetoolsSDK\DTOs\Discount\OnTotalPrice($value) : parent::assignMember($name, $value),
            'discountTypeCombination' => $value instanceof \stdClass ? $this->discountTypeCombination = new \CommercetoolsSDK\DTOs\Discount\TypeCombination($value) : parent::assignMember($name, $value),
            'inventoryMode' => is_string($value) ? $this->inventoryMode = \CommercetoolsSDK\Enums\InventoryModeEnum::from($value) : parent::assignMember($name, $value),
            'lastMessageSequenceNumber' => is_int($value) ? $this->lastMessageSequenceNumber = $value : parent::assignMember($name, $value),
            'lineItems' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->lineItems = new \CommercetoolsSDK\Collections\LineItemArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\LineItem::class)) : parent::assignMember($name, $value),
            'locale' => is_string($value) ? $this->locale = $value : parent::assignMember($name, $value),
            'orderNumber' => is_string($value) ? $this->orderNumber = $value : parent::assignMember($name, $value),
            'orderState' => is_string($value) ? $this->orderState = \CommercetoolsSDK\Enums\State\OrderEnum::from($value) : parent::assignMember($name, $value),
            'origin' => is_string($value) ? $this->origin = \CommercetoolsSDK\Enums\OriginEnum::from($value) : parent::assignMember($name, $value),
            'paymentInfo' => $value instanceof \stdClass ? $this->paymentInfo = new \CommercetoolsSDK\DTOs\Payment\Info($value) : parent::assignMember($name, $value),
            'paymentState' => is_string($value) ? $this->paymentState = \CommercetoolsSDK\Enums\State\PaymentEnum::from($value) : parent::assignMember($name, $value),
            'priceRoundingMode' => is_string($value) ? $this->priceRoundingMode = \CommercetoolsSDK\Enums\RoundingModeEnum::from($value) : parent::assignMember($name, $value),
            'purchaseOrderNumber' => is_string($value) ? $this->purchaseOrderNumber = $value : parent::assignMember($name, $value),
            'returnInfo' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->returnInfo = new \CommercetoolsSDK\Collections\ReturnInfoArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\ReturnInfo::class)) : parent::assignMember($name, $value),
            'shipmentState' => is_string($value) ? $this->shipmentState = \CommercetoolsSDK\Enums\ShipmentStateEnum::from($value) : parent::assignMember($name, $value),
            'shipping' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->shipping = new \CommercetoolsSDK\Collections\ShippingArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Shipping::class)) : parent::assignMember($name, $value),
            'shippingCustomFields' => $value instanceof \stdClass ? $this->shippingCustomFields = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'shippingInfo' => $value instanceof \stdClass ? $this->shippingInfo = new \CommercetoolsSDK\DTOs\ShippingInfo($value) : parent::assignMember($name, $value),
            'shippingKey' => is_string($value) ? $this->shippingKey = $value : parent::assignMember($name, $value),
            'shippingMode' => is_string($value) ? $this->shippingMode = \CommercetoolsSDK\Enums\ShippingModeEnum::from($value) : parent::assignMember($name, $value),
            'store' => $value instanceof \stdClass ? $this->store = new \CommercetoolsSDK\DTOs\Store\KeyReference($value) : parent::assignMember($name, $value),
            'syncInfo' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->syncInfo = new \CommercetoolsSDK\Collections\SyncInfoArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\SyncInfo::class)) : parent::assignMember($name, $value),
            'taxCalculationMode' => is_string($value) ? $this->taxCalculationMode = \CommercetoolsSDK\Enums\TaxCalculationModeEnum::from($value) : parent::assignMember($name, $value),
            'taxMode' => is_string($value) ? $this->taxMode = \CommercetoolsSDK\Enums\TaxModeEnum::from($value) : parent::assignMember($name, $value),
            'taxRoundingMode' => is_string($value) ? $this->taxRoundingMode = \CommercetoolsSDK\Enums\RoundingModeEnum::from($value) : parent::assignMember($name, $value),
            'taxedPrice' => $value instanceof \stdClass ? $this->taxedPrice = new \CommercetoolsSDK\DTOs\Taxed\Price($value) : parent::assignMember($name, $value),
            'taxedShippingPrice' => $value instanceof \stdClass ? $this->taxedShippingPrice = new \CommercetoolsSDK\DTOs\Taxed\Price($value) : parent::assignMember($name, $value),
            'totalPrice' => $value instanceof \stdClass ? $this->totalPrice = new \CommercetoolsSDK\DTOs\CentPrecisionMoney($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
