<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class TailoringAddVariantAction extends \CommercetoolsSDK\DTOs\Product\TailoringUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    /**
     * Media assets for the Product Variant Tailoring.
     */
    public \CommercetoolsSDK\Collections\Asset\DraftArray $assets;
    /**
     * Attributes for the Product Variant Tailoring.
     */
    public \CommercetoolsSDK\Collections\Product\TailoringAttributeArray $attributes;
    /**
     * The `id` of the tailored ProductVariant or Variant to update.
     * Format: int64
     */
    public int $id;
    /**
     * Images for the Product Variant Tailoring.
     */
    public \CommercetoolsSDK\Collections\ImageArray $images;
    /**
     * The `sku` of the tailored ProductVariant or Variant to update.
     */
    public string $sku;
    /**
     * Whether the new Product Variant Tailoring is only staged. If `false` the new Product Variant Tailoring is both current and staged.
     */
    public bool $staged;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'assets' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->assets = new \CommercetoolsSDK\Collections\Asset\DraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Asset\Draft::class)) : parent::assignMember($name, $value),
            'attributes' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->attributes = new \CommercetoolsSDK\Collections\Product\TailoringAttributeArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Product\TailoringAttribute::class)) : parent::assignMember($name, $value),
            'id' => is_int($value) ? $this->id = $value : parent::assignMember($name, $value),
            'images' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->images = new \CommercetoolsSDK\Collections\ImageArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Image::class)) : parent::assignMember($name, $value),
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
