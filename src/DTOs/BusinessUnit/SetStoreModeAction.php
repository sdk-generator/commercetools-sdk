<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\BusinessUnit;

final class SetStoreModeAction extends \CommercetoolsSDK\DTOs\BusinessUnit\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'storeMode',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\Enums\StoreModeEnum $storeMode;
    /**
     * Set the [Stores](ctp:api:type:Store) the Business Unit is associated with. Can only be set if `storeMode` is `Explicit`.
     */
    public \CommercetoolsSDK\Collections\Store\ResourceIdentifierArray $stores;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'storeMode' => is_string($value) ? $this->storeMode = \CommercetoolsSDK\Enums\StoreModeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
