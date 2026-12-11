<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant;

final class SetAttributesAction extends \CommercetoolsSDK\DTOs\Variant\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'attributes',
    ];

    /**
     * Attributes to set for the Variant according to the respective [AttributeDefinition](ctp:api:type:AttributeDefinition).
     */
    public \CommercetoolsSDK\Collections\AttributeArray $attributes;
    /**
     * Whether only the staged attributes are updated. If `false`, both the current and staged attributes are updated.
     */
    public bool $staged;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'attributes' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->attributes = new \CommercetoolsSDK\Collections\AttributeArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Attribute::class)) : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
