<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class ReferencedResourceNotFoundError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'message',
        'typeId',
    ];

    /**
     * Unique identifier of the referenced resource, if known.
     */
    public string $id;
    /**
     * User-defined unique identifier of the referenced resource, if known.
     */
    public string $key;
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
