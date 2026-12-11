<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Attribute;

final class EnumType extends \CommercetoolsSDK\DTOs\Attribute\Type
{
    public const array REQUIRED_FIELDS = [
        'name',
        'values',
    ];

    /**
     * Available values that can be assigned to Products.
     */
    public \CommercetoolsSDK\Collections\Attribute\PlainEnumValueArray $values;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'values' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->values = new \CommercetoolsSDK\Collections\Attribute\PlainEnumValueArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Attribute\PlainEnumValue::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
