<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Review\SetTargetAction;

final class TargetDTO extends \SDKGenerator\Runtime\DTO
{
    /**
     * Unique identifier of the referenced resource. Required if `key` is absent.
     */
    public string $id;
    /**
     * User-defined unique identifier of the referenced resource. Required if `id` is absent.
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
