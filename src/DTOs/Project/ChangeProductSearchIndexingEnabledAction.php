<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Project;

final class ChangeProductSearchIndexingEnabledAction extends \CommercetoolsSDK\DTOs\Project\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'enabled',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Whether to enable product indexing for the storefront search APIs selected by `mode`.
     *
     * - If `true`, indexing starts for the selected API and the corresponding status changes to `"Indexing"`. After indexing finishes, the status changes to `"Activated"` and the selected API becomes available.
     * - If `false`, indexing stops and the selected API become unavailable. The corresponding [SearchIndexingConfiguration](ctp:api:type:SearchIndexingConfiguration) `status` changes to `"Deactivated"`.
     */
    public bool $enabled;
    /**
     * Controls whether the action should apply to [Product Projection Search](/api/projects/product-projection-search) or to [Product Search](/api/projects/product-search).
     */
    public \CommercetoolsSDK\Enums\SearchIndexingModeEnum $mode;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'enabled' => is_bool($value) ? $this->enabled = $value : parent::assignMember($name, $value),
            'mode' => is_string($value) ? $this->mode = \CommercetoolsSDK\Enums\SearchIndexingModeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
