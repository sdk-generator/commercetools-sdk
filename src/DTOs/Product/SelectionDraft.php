<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SelectionDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'name',
    ];

    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    /**
     * User-defined unique identifier for the ProductSelection.
     */
    public string $key;
    /**
     * Mode of the Product Selection.
     */
    public \CommercetoolsSDK\Enums\SelectionMode\ProductEnum $mode;
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    /**
     * Type of the Product Selection.
     */
    public \CommercetoolsSDK\Enums\SelectionTypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'mode' => is_string($value) ? $this->mode = \CommercetoolsSDK\Enums\SelectionMode\ProductEnum::from($value) : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \CommercetoolsSDK\Enums\SelectionTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
