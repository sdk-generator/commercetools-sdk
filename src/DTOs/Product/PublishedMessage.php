<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class PublishedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'productProjection',
        'removedImageUrls',
        'resource',
        'resourceVersion',
        'scope',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Product\Projection $productProjection;
    /**
     * List of image URLs which were removed during the [Publish](ctp:api:type:ProductPublishAction) update action.
     */
    public \TypedArray\StringArray $removedImageUrls;
    public \CommercetoolsSDK\Enums\PublishScopeEnum $scope;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'removedImageUrls' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->removedImageUrls = $list : parent::assignMember($name, $value),
            'scope' => is_string($value) ? $this->scope = \CommercetoolsSDK\Enums\PublishScopeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
