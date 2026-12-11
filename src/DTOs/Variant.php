<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class Variant extends \CommercetoolsSDK\DTOs\Base\Resource
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'current',
        'id',
        'lastModifiedAt',
        'product',
        'published',
        'variantId',
        'version',
    ];

    protected const array VALIDATION = [
        'variantId' => [
            'format' => 'int32',
        ],
    ];

    public \CommercetoolsSDK\DTOs\CreatedBy $createdBy;
    public \CommercetoolsSDK\DTOs\Variant\Data $current;
    /**
     * User-defined unique identifier of the Variant.
     * This is different from [Product](ctp:api:type:Product) `key`.
     */
    public string $key;
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
    public \CommercetoolsSDK\DTOs\Product\Reference $product;
    /**
     * Whether the Variant is published, `false` if it is unpublished.
     */
    public bool $published;
    public \CommercetoolsSDK\DTOs\Variant\Data $staged;
    /**
     * A unique, sequential identifier of the Variant within the parent Product.
     * Format: int32
     */
    public int $variantId {
        set {
            $this->assigning('variantId', $value);
            $this->variantId = $value;
        }
    }
    /**
     * Warnings about processing of a request.
     * Appears in response to requests with response status code `202 Accepted`.
     */
    public \CommercetoolsSDK\Collections\WarningObjectArray $warnings;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'current' => $value instanceof \stdClass ? $this->current = new \CommercetoolsSDK\DTOs\Variant\Data($value) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'published' => is_bool($value) ? $this->published = $value : parent::assignMember($name, $value),
            'staged' => $value instanceof \stdClass ? $this->staged = new \CommercetoolsSDK\DTOs\Variant\Data($value) : parent::assignMember($name, $value),
            'variantId' => is_int($value) ? $this->variantId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
