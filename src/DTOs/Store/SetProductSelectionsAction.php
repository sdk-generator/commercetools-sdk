<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class SetProductSelectionsAction extends \CommercetoolsSDK\DTOs\Store\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const array VALIDATION = [
        'productSelections' => [
            'maxItems' => 100,
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set.
     *
     * - If provided, Product Selections for which `active` is set to `true` are available in the Store.
     * - If omitted or provided as empty array, the action removes all Product Selections from this Store, meaning all Products in the [Project](ctp:api:type:Project) are available in this Store.
     */
    public \CommercetoolsSDK\Collections\Product\SelectionSettingDraftArray $productSelections {
        set {
            $this->assigning('productSelections', $value);
            $this->productSelections = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'productSelections' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->productSelections = new \CommercetoolsSDK\Collections\Product\SelectionSettingDraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Product\SelectionSettingDraft::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
