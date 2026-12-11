<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Attribute;

final class GroupSetAttributesAction extends \CommercetoolsSDK\DTOs\Attribute\GroupUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'attributes',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * New unique values to set.
     */
    public \CommercetoolsSDK\Collections\Attribute\ReferenceArray $attributes;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'attributes' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->attributes = new \CommercetoolsSDK\Collections\Attribute\ReferenceArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Attribute\Reference::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
