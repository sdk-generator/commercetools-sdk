<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class AddLineItemAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[a-zA-Z0-9_-]',
        ],
    ];

    /**
     * Date and time (UTC) the Line Item was added to the Cart.
     * If not set, it defaults to the current date and time.
     *
     * Optional for backwards compatibility reasons.
     * Format: date-time
     */
    public string $addedAt;
    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    public \CommercetoolsSDK\DTOs\Channel\ResourceIdentifier $distributionChannel;
    public \CommercetoolsSDK\DTOs\Money $externalPrice;
    public \CommercetoolsSDK\DTOs\External\TaxRateDraft $externalTaxRate;
    public \CommercetoolsSDK\DTOs\External\LineItemTotalPrice $externalTotalPrice;
    public \CommercetoolsSDK\Enums\InventoryModeEnum $inventoryMode;
    /**
     * User-defined identifier of the LineItem. Must be unique among LineItems in the Cart.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    /**
     * Sets the external Tax Rates for individual Shipping Methods, if the Cart has the `External` [TaxMode](ctp:api:type:TaxMode) and `Multiple` [ShippingMode](ctp:api:type:ShippingMode).
     */
    public \CommercetoolsSDK\Collections\Method\ExternalTaxRateDraftArray $perMethodExternalTaxRate;
    /**
     * `id` of the published [Product](ctp:api:type:Product).
     *
     * Either the `productId` and `variantId`, or `sku` must be provided.
     */
    public string $productId;
    /**
     * Quantity of the Product Variant to add to the Cart.
     * Format: int64
     */
    public int $quantity;
    public \CommercetoolsSDK\DTOs\LineItem\RecurrenceInfoDraft $recurrenceInfo;
    public \CommercetoolsSDK\DTOs\ItemShipping\DetailsDraft $shippingDetails;
    /**
     * SKU of the [ProductVariant](ctp:api:type:ProductVariant).
     *
     * Either the `productId` and `variantId`, or `sku` must be provided.
     */
    public string $sku;
    public \CommercetoolsSDK\DTOs\Channel\ResourceIdentifier $supplyChannel;
    /**
     * `id` of the [ProductVariant](ctp:api:type:ProductVariant) in the Product.
     * If omitted, the Master Variant is used.
     *
     * Either the `productId` and `variantId`, or `sku` must be provided.
     * Format: int64
     */
    public int $variantId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'addedAt' => is_string($value) ? $this->addedAt = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'externalPrice' => $value instanceof \stdClass ? $this->externalPrice = new \CommercetoolsSDK\DTOs\Money($value) : parent::assignMember($name, $value),
            'externalTaxRate' => $value instanceof \stdClass ? $this->externalTaxRate = new \CommercetoolsSDK\DTOs\External\TaxRateDraft($value) : parent::assignMember($name, $value),
            'externalTotalPrice' => $value instanceof \stdClass ? $this->externalTotalPrice = new \CommercetoolsSDK\DTOs\External\LineItemTotalPrice($value) : parent::assignMember($name, $value),
            'inventoryMode' => is_string($value) ? $this->inventoryMode = \CommercetoolsSDK\Enums\InventoryModeEnum::from($value) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'perMethodExternalTaxRate' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->perMethodExternalTaxRate = new \CommercetoolsSDK\Collections\Method\ExternalTaxRateDraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Method\ExternalTaxRateDraft::class)) : parent::assignMember($name, $value),
            'productId' => is_string($value) ? $this->productId = $value : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            'recurrenceInfo' => $value instanceof \stdClass ? $this->recurrenceInfo = new \CommercetoolsSDK\DTOs\LineItem\RecurrenceInfoDraft($value) : parent::assignMember($name, $value),
            'shippingDetails' => $value instanceof \stdClass ? $this->shippingDetails = new \CommercetoolsSDK\DTOs\ItemShipping\DetailsDraft($value) : parent::assignMember($name, $value),
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            'variantId' => is_int($value) ? $this->variantId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
