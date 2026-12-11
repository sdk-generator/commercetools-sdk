<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\AssociateRole;

/**
 * [KeyReference](ctp:api:type:KeyReference) to an [AssociateRole](ctp:api:type:AssociateRole).
 */
final class KeyReference extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'key',
        'typeId',
    ];

    /**
     * Unique and immutable key of the referenced [AssociateRole](ctp:api:type:AssociateRole).
     */
    public string $key;
    public \CommercetoolsSDK\Enums\ReferenceTypeId\ReferenceTypeIdEnum $typeId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'typeId' => is_string($value) ? $this->typeId = \CommercetoolsSDK\Enums\ReferenceTypeId\ReferenceTypeIdEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
