<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant;

final class ImagesSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'images',
        'oldImages',
        'product',
        'staged',
        'type',
    ];

    /**
     * The images that were set on the Variant.
     */
    public \CommercetoolsSDK\Collections\ImageArray $images;
    /**
     * The previous images of the Variant.
     */
    public \CommercetoolsSDK\Collections\ImageArray $oldImages;
    public \CommercetoolsSDK\DTOs\Product\Reference $product;
    /**
     * Whether the update was only applied to the staged Variant.
     */
    public bool $staged;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'images' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->images = new \CommercetoolsSDK\Collections\ImageArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Image::class)) : parent::assignMember($name, $value),
            'oldImages' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->oldImages = new \CommercetoolsSDK\Collections\ImageArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Image::class)) : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
