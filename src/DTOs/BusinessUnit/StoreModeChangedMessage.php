<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\BusinessUnit;

final class StoreModeChangedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'oldStoreMode',
        'oldStores',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'storeMode',
        'stores',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\Enums\StoreModeEnum $oldStoreMode;
    /**
     * [Stores](ctp:api:type:Store) of the [Business Unit](ctp:api:type:BusinessUnit) before the [Set Store Mode](ctp:api:type:BusinessUnitSetStoreModeAction) update action.
     */
    public \CommercetoolsSDK\Collections\Store\KeyReferenceArray $oldStores;
    public \CommercetoolsSDK\Enums\StoreModeEnum $storeMode;
    /**
     * [Stores](ctp:api:type:Store) of the [Business Unit](ctp:api:type:BusinessUnit) after the [Set Store Mode](ctp:api:type:BusinessUnitSetStoreModeAction) update action.
     */
    public \CommercetoolsSDK\Collections\Store\KeyReferenceArray $stores;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'oldStoreMode' => is_string($value) ? $this->oldStoreMode = \CommercetoolsSDK\Enums\StoreModeEnum::from($value) : parent::assignMember($name, $value),
            'oldStores' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->oldStores = new \CommercetoolsSDK\Collections\Store\KeyReferenceArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Store\KeyReference::class)) : parent::assignMember($name, $value),
            'storeMode' => is_string($value) ? $this->storeMode = \CommercetoolsSDK\Enums\StoreModeEnum::from($value) : parent::assignMember($name, $value),
            'stores' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->stores = new \CommercetoolsSDK\Collections\Store\KeyReferenceArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Store\KeyReference::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
