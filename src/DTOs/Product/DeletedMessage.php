<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class DeletedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'removedImageUrls',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Product\Projection $currentProjection;
    /**
     * List of image URLs that were removed during the [Delete Product](ctp:api:type:Product) request.
     */
    public \TypedArray\StringArray $removedImageUrls;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'removedImageUrls' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->removedImageUrls = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
