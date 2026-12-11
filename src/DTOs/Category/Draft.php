<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Category;

final class Draft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'name',
        'slug',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    /**
     * Media related to the Category.
     */
    public \CommercetoolsSDK\Collections\Asset\DraftArray $assets;
    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    public \CommercetoolsSDK\DTOs\LocalizedString $description;
    /**
     * Additional identifier for external systems like customer relationship management (CRM) or enterprise resource planning (ERP).
     */
    public string $externalId;
    /**
     * User-defined unique identifier for the Category.
     *
     * This field is optional for backwards compatibility reasons, but we strongly recommend setting it. Keys are mandatory for importing Categories with the [Import API](/api/import-export/overview) and the [Merchant Center](/merchant-center/import-data).
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\LocalizedString $metaDescription;
    public \CommercetoolsSDK\DTOs\LocalizedString $metaKeywords;
    public \CommercetoolsSDK\DTOs\LocalizedString $metaTitle;
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    /**
     * A decimal value between 0 and 1 used to order Categories within the same level of the category tree. When sorted in ascending order, Categories with a lower `orderHint` appear before those with a higher value (for example, `0.05` before `0.07`).
     * If not set, a random value is assigned.
     */
    public string $orderHint;
    public \CommercetoolsSDK\DTOs\Category\ResourceIdentifier $parent;
    public \CommercetoolsSDK\DTOs\LocalizedString $slug;
    /**
     * [Stores](ctp:api:type:Store) to assign the Category to.
     *
     * - If not defined or set to an empty array, the Category is global.
     * - If defined, you must have access to each referenced Store; otherwise, an [InvalidInput](ctp:api:type:InvalidInputError) error is returned.
     *
     *   If the Category has a parent category, and the parent is assigned to Stores, this value must be a non-empty subset of the parent's Stores.
     */
    public \CommercetoolsSDK\Collections\Store\ResourceIdentifierArray $stores;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'assets' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->assets = new \CommercetoolsSDK\Collections\Asset\DraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Asset\Draft::class)) : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'externalId' => is_string($value) ? $this->externalId = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'orderHint' => is_string($value) ? $this->orderHint = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
