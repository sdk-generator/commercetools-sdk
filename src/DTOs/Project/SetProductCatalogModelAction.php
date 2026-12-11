<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Project;

final class SetProductCatalogModelAction extends \CommercetoolsSDK\DTOs\Project\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'productCatalogModel',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\Enums\CatalogModelEnum $productCatalogModel;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'productCatalogModel' => is_string($value) ? $this->productCatalogModel = \CommercetoolsSDK\Enums\CatalogModelEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
