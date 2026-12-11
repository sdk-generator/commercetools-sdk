<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Resource;

/**
 * Draft type to create a [Reference](ctp:api:type:Reference) or a [KeyReference](ctp:api:type:KeyReference) to a resource. Provide either the `id` or (wherever supported) the `key` of the resource to reference, but depending on the API endpoint the response returns either a Reference or a KeyReference. For example, the field `parent` of a [CategoryDraft](ctp:api:type:CategoryDraft) takes a ResourceIdentifier for its value while the value of the corresponding field of a [Category](ctp:api:type:Category) is a Reference.
 *
 * Each resource type has its corresponding ResourceIdentifier, like [ChannelResourceIdentifier](ctp:api:type:ChannelResourceIdentifier).
 */
class Identifier extends \SDKGenerator\Runtime\DTO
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
