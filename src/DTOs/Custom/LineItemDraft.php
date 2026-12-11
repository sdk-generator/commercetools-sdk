<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Custom;

final class LineItemDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'money',
        'name',
        'slug',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[a-zA-Z0-9_-]',
        ],
    ];

    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    public \CommercetoolsSDK\DTOs\External\TaxRateDraft $externalTaxRate;
    /**
     * User-defined identifier of the Custom Line Item. Must be unique among Custom Line Items in the Cart.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\Money $money;
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    /**
     * - If `Standard`, Cart Discounts with a matching [CartDiscountCustomLineItemsTarget](ctp:api:type:CartDiscountCustomLineItemsTarget), [MultiBuyCustomLineItemsTarget](ctp:api:type:MultiBuyCustomLineItemsTarget), or [CartDiscountPatternTarget](ctp:api:type:CartDiscountPatternTarget) are applied to the Custom Line Item.
     * - If `External`, Cart Discounts are not considered on the Custom Line Item.
     */
    public \CommercetoolsSDK\Enums\LineItemPriceModeEnum $priceMode;
    /**
     * Number of Custom Line Items to add to the Cart.
     * Format: int64
     */
    public int $quantity;
    public \CommercetoolsSDK\DTOs\Custom\LineItemRecurrenceInfoDraft $recurrenceInfo;
    public \CommercetoolsSDK\DTOs\ItemShipping\DetailsDraft $shippingDetails;
    /**
     * User-defined identifier used in a deep-link URL for the Custom Line Item.
     * It must match the pattern `[a-zA-Z0-9_-]{2,256}`.
     */
    public string $slug;
    public \CommercetoolsSDK\DTOs\TaxCategory\ResourceIdentifier $taxCategory;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'externalTaxRate' => $value instanceof \stdClass ? $this->externalTaxRate = new \CommercetoolsSDK\DTOs\External\TaxRateDraft($value) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'money' => $value instanceof \stdClass ? $this->money = new \CommercetoolsSDK\DTOs\Money($value) : parent::assignMember($name, $value),
            'priceMode' => is_string($value) ? $this->priceMode = \CommercetoolsSDK\Enums\LineItemPriceModeEnum::from($value) : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            'recurrenceInfo' => $value instanceof \stdClass ? $this->recurrenceInfo = new \CommercetoolsSDK\DTOs\Custom\LineItemRecurrenceInfoDraft($value) : parent::assignMember($name, $value),
            'shippingDetails' => $value instanceof \stdClass ? $this->shippingDetails = new \CommercetoolsSDK\DTOs\ItemShipping\DetailsDraft($value) : parent::assignMember($name, $value),
            'slug' => is_string($value) ? $this->slug = $value : parent::assignMember($name, $value),
            'taxCategory' => $value instanceof \stdClass ? $this->taxCategory = new \CommercetoolsSDK\DTOs\TaxCategory\ResourceIdentifier($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
