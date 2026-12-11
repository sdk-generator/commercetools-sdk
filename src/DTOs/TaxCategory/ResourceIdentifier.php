<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\TaxCategory;

/**
 * [ResourceIdentifier](ctp:api:type:ResourceIdentifier) to a [TaxCategory](ctp:api:type:TaxCategory). Either `id` or `key` is required. If both are set, an [InvalidJsonInput](ctp:api:type:InvalidJsonInputError) error is returned.
 */
final class ResourceIdentifier extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    /**
     * Unique identifier of the referenced resource. Required if `key` is absent.
     */
    public string $id;
    /**
     * User-defined unique identifier of the referenced [TaxCategory](ctp:api:type:TaxCategory). Required if `id` is absent.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\Enums\ReferenceTypeId\ReferenceTypeIdEnum $typeId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'typeId' => is_string($value) ? $this->typeId = \CommercetoolsSDK\Enums\ReferenceTypeId\ReferenceTypeIdEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
