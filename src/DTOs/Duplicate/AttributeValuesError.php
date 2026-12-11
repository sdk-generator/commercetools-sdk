<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Duplicate;

final class AttributeValuesError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'attributes',
        'code',
        'message',
    ];

    /**
     * Conflicting Attributes.
     */
    public \CommercetoolsSDK\Collections\AttributeArray $attributes;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'attributes' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->attributes = new \CommercetoolsSDK\Collections\AttributeArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Attribute::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
