<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\LineItem;

/**
 * Represents a snapshot of a Product Variant at the time it was imported with the Order. The Product Variant can be specified by providing a `productId` and `variant.id`, or by providing a `variant.sku`.
 */
final class ImportDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'name',
        'price',
        'quantity',
        'variant',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[a-zA-Z0-9_-]',
        ],
    ];

    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    public \CommercetoolsSDK\DTOs\Channel\ResourceIdentifier $distributionChannel;
    public \CommercetoolsSDK\Enums\InventoryModeEnum $inventoryMode;
    /**
     * User-defined identifier of the Line Item. Must be unique among Line Items in the Order.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    public \CommercetoolsSDK\DTOs\Price\Draft $price;
    /**
     * `id` of the [Product](ctp:api:type:Product) the Product Variant belongs to.
     *
     * If provided, you must also set `variant.id`.
     */
    public string $productId;
    /**
     * Quantity of the Product Variant. Can be a negative value.
     * Format: int64
     */
    public int $quantity;
    public \CommercetoolsSDK\DTOs\ItemShipping\DetailsDraft $shippingDetails;
    /**
     * States of the Line Item.
     */
    public \CommercetoolsSDK\Collections\ItemStateArray $state;
    public \CommercetoolsSDK\DTOs\Channel\ResourceIdentifier $supplyChannel;
    public \CommercetoolsSDK\DTOs\TaxRate $taxRate;
    public \CommercetoolsSDK\DTOs\Taxed\PriceDraft $taxedPrice;
    public \CommercetoolsSDK\DTOs\Product\VariantImportDraft $variant;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'inventoryMode' => is_string($value) ? $this->inventoryMode = \CommercetoolsSDK\Enums\InventoryModeEnum::from($value) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'price' => $value instanceof \stdClass ? $this->price = new \CommercetoolsSDK\DTOs\Price\Draft($value) : parent::assignMember($name, $value),
            'productId' => is_string($value) ? $this->productId = $value : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            'shippingDetails' => $value instanceof \stdClass ? $this->shippingDetails = new \CommercetoolsSDK\DTOs\ItemShipping\DetailsDraft($value) : parent::assignMember($name, $value),
            'state' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->state = new \CommercetoolsSDK\Collections\ItemStateArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\ItemState::class)) : parent::assignMember($name, $value),
            'taxRate' => $value instanceof \stdClass ? $this->taxRate = new \CommercetoolsSDK\DTOs\TaxRate($value) : parent::assignMember($name, $value),
            'taxedPrice' => $value instanceof \stdClass ? $this->taxedPrice = new \CommercetoolsSDK\DTOs\Taxed\PriceDraft($value) : parent::assignMember($name, $value),
            'variant' => $value instanceof \stdClass ? $this->variant = new \CommercetoolsSDK\DTOs\Product\VariantImportDraft($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
