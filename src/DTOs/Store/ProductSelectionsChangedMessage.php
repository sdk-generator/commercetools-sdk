<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class ProductSelectionsChangedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * [ProductSelectionSettings](ctp:api:type:ProductSelectionSetting) that were added to the [Store](ctp:api:type:Store).
     */
    public \CommercetoolsSDK\Collections\Product\SelectionSettingArray $addedProductSelections;
    /**
     * [ProductSelectionSettings](ctp:api:type:ProductSelectionSetting) that were removed from the [Store](ctp:api:type:Store).
     */
    public \CommercetoolsSDK\Collections\Product\SelectionSettingArray $removedProductSelections;
    /**
     * [ProductSelectionSettings](ctp:api:type:ProductSelectionSetting) that were updated in the [Store](ctp:api:type:Store).
     */
    public \CommercetoolsSDK\Collections\Product\SelectionSettingArray $updatedProductSelections;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'addedProductSelections' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->addedProductSelections = new \CommercetoolsSDK\Collections\Product\SelectionSettingArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Product\SelectionSetting::class)) : parent::assignMember($name, $value),
            'removedProductSelections' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->removedProductSelections = new \CommercetoolsSDK\Collections\Product\SelectionSettingArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Product\SelectionSetting::class)) : parent::assignMember($name, $value),
            'updatedProductSelections' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->updatedProductSelections = new \CommercetoolsSDK\Collections\Product\SelectionSettingArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Product\SelectionSetting::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
