<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class PublishedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'productProjection',
        'removedImageUrls',
        'scope',
        'type',
    ];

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
