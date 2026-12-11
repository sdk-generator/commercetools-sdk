<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class ChangeAssetOrderAction extends \CommercetoolsSDK\DTOs\Product\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'assetOrder',
    ];

    /**
     * All existing Asset `id`s of the ProductVariant in the desired new order.
     */
    public \TypedArray\StringArray $assetOrder;
    /**
     * The `sku` of the ProductVariant to update.
     */
    public string $sku;
    /**
     * Whether only staged `assets` are updated. If `false`, both current and staged `assets` are updated.
     */
    public bool $staged;
    /**
     * The `id` of the ProductVariant to update.
     * Format: int64
     */
    public int $variantId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'assetOrder' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->assetOrder = $list : parent::assignMember($name, $value),
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            'variantId' => is_int($value) ? $this->variantId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
