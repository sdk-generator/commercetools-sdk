<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class TailoringSetExternalImagesAction extends \CommercetoolsSDK\DTOs\Product\TailoringUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    /**
     * Images of the tailored ProductVariant or Variant.
     *
     * Don't provide this field if you want to remove all images from the tailored ProductVariant or Variant.
     * Set to `[]` (empty) if you want to hide all images of the original ProductVariant or Variant on the tailored ProductVariant or Variant.
     */
    public \CommercetoolsSDK\Collections\ImageArray $images;
    /**
     * The `sku` of the tailored ProductVariant or Variant to update.
     */
    public string $sku;
    /**
     * Whether only the staged `images` is updated. If `false`, both the current and staged `images` are updated.
     */
    public bool $staged;
    /**
     * The `id` of the tailored ProductVariant or Variant to update.
     * Format: int64
     */
    public int $variantId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'images' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->images = new \CommercetoolsSDK\Collections\ImageArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Image::class)) : parent::assignMember($name, $value),
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            'variantId' => is_int($value) ? $this->variantId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
