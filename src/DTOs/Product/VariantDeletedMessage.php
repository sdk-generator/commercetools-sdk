<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class VariantDeletedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'removedImageUrls',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'staged',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * List of image URLs that were removed with the [Remove Product Variant](ctp:api:type:ProductRemoveVariantAction) update action.
     */
    public \TypedArray\StringArray $removedImageUrls;
    /**
     * Whether this message informs that only the staged ProductVariant has been removed by the update action.
     * If `false`, both the current and staged ProductVariant have been removed.
     */
    public bool $staged;
    public \CommercetoolsSDK\DTOs\Product\Variant $variant;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'removedImageUrls' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->removedImageUrls = $list : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            'variant' => $value instanceof \stdClass ? $this->variant = new \CommercetoolsSDK\DTOs\Product\Variant($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
