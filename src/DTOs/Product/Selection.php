<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class Selection extends \CommercetoolsSDK\DTOs\Base\Resource
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'mode',
        'name',
        'productCount',
        'version',
    ];

    protected const array VALIDATION = [
        'productCount' => [
            'format' => 'int32',
        ],
    ];

    public \CommercetoolsSDK\DTOs\CreatedBy $createdBy;
    public \CommercetoolsSDK\DTOs\Custom\Fields $custom;
    /**
     * User-defined unique identifier of the ProductSelection.
     */
    public string $key;
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
    /**
     * Specifies in which way the Products are assigned to the ProductSelection.
     * Currently, the only way of doing this is to specify each Product individually, either by [including or excluding](ctp:api:type:ProductSelectionMode) them explicitly.
     */
    public \CommercetoolsSDK\Enums\SelectionMode\ProductEnum $mode;
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    /**
     * Number of Products that are currently assigned to this ProductSelection.
     * Format: int32
     */
    public int $productCount {
        set {
            $this->assigning('productCount', $value);
            $this->productCount = $value;
        }
    }
    public \CommercetoolsSDK\Enums\SelectionTypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'mode' => is_string($value) ? $this->mode = \CommercetoolsSDK\Enums\SelectionMode\ProductEnum::from($value) : parent::assignMember($name, $value),
            'productCount' => is_int($value) ? $this->productCount = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \CommercetoolsSDK\Enums\SelectionTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
