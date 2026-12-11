<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class Tailoring extends \CommercetoolsSDK\DTOs\Base\Resource
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'current',
        'hasStagedChanges',
        'id',
        'lastModifiedAt',
        'product',
        'published',
        'staged',
        'store',
        'version',
    ];

    public \CommercetoolsSDK\DTOs\CreatedBy $createdBy;
    public \CommercetoolsSDK\DTOs\Product\TailoringData $current;
    /**
     * Whether the `staged` data is different from the `current` data.
     */
    public bool $hasStagedChanges;
    /**
     * User-defined unique identifier of the ProductTailoring.
     */
    public string $key;
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
    public \CommercetoolsSDK\DTOs\Product\Reference $product;
    /**
     * Whether the tailored information contained in the `current` [ProductTailoringData](ctp:api:type:ProductTailoringData) is provided when [retrieving the ProductProjection in Store](/api/projects/product-tailoring#retrieve-product-projection-with-tailored-information).
     * For information not part of the ProductTailoringData, the original information contained in the [ProductData](ctp:api:type:ProductData) is provided.
     * If `false`, only the original information contained in the ProductData is provided.
     */
    public bool $published;
    public \CommercetoolsSDK\DTOs\Product\TailoringData $staged;
    public \CommercetoolsSDK\DTOs\Store\KeyReference $store;
    /**
     * Warnings about processing of a request.
     * Appears in response to requests with response status code `202 Accepted`.
     */
    public \CommercetoolsSDK\Collections\WarningObjectArray $warnings;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'current' => $value instanceof \stdClass ? $this->current = new \CommercetoolsSDK\DTOs\Product\TailoringData($value) : parent::assignMember($name, $value),
            'hasStagedChanges' => is_bool($value) ? $this->hasStagedChanges = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'published' => is_bool($value) ? $this->published = $value : parent::assignMember($name, $value),
            'staged' => $value instanceof \stdClass ? $this->staged = new \CommercetoolsSDK\DTOs\Product\TailoringData($value) : parent::assignMember($name, $value),
            'store' => $value instanceof \stdClass ? $this->store = new \CommercetoolsSDK\DTOs\Store\KeyReference($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
