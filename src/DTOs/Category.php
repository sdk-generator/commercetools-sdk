<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class Category extends \CommercetoolsSDK\DTOs\Base\Resource
{
    public const array REQUIRED_FIELDS = [
        'ancestors',
        'createdAt',
        'id',
        'lastModifiedAt',
        'name',
        'orderHint',
        'slug',
        'stores',
        'version',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    /**
     * Contains the parent path towards the root Category.
     */
    public \CommercetoolsSDK\Collections\Category\ReferenceArray $ancestors;
    /**
     * Media related to the Category.
     */
    public \CommercetoolsSDK\Collections\AssetArray $assets;
    public \CommercetoolsSDK\DTOs\CreatedBy $createdBy;
    public \CommercetoolsSDK\DTOs\Custom\Fields $custom;
    public \CommercetoolsSDK\DTOs\LocalizedString $description;
    /**
     * Additional identifier for external systems like customer relationship management (CRM) or enterprise resource planning (ERP).
     */
    public string $externalId;
    /**
     * User-defined unique identifier of the Category.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
    public \CommercetoolsSDK\DTOs\LocalizedString $metaDescription;
    public \CommercetoolsSDK\DTOs\LocalizedString $metaKeywords;
    public \CommercetoolsSDK\DTOs\LocalizedString $metaTitle;
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    /**
     * A decimal value between 0 and 1 used to order Categories within the same level of the category tree. When sorted in ascending order, Categories with a lower `orderHint` appear before those with a higher value (for example, `0.05` before `0.07`).
     */
    public string $orderHint;
    public \CommercetoolsSDK\DTOs\Category\Reference $parent;
    public \CommercetoolsSDK\DTOs\LocalizedString $slug;
    /**
     * [Stores](ctp:api:type:Store) to which the Category is assigned and that you have permission to access.
     *
     * If `stores` is empty, the Category is global and available in every [Store](ctp:api:type:Store).
     *
     * If the Category is created via the [Store-specific endpoint](ctp:api:endpoint:/{projectKey}/in-store/key={storeKey}/categories:POST), the Store specified in the request path is automatically added to the field value.
     */
    public \CommercetoolsSDK\Collections\Store\KeyReferenceArray $stores;
    /**
     * Warnings about processing of a request.
     * Appears in response to requests with response status code `202 Accepted`.
     */
    public \CommercetoolsSDK\Collections\WarningObjectArray $warnings;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'assets' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->assets = new \CommercetoolsSDK\Collections\AssetArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Asset::class)) : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'externalId' => is_string($value) ? $this->externalId = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'orderHint' => is_string($value) ? $this->orderHint = $value : parent::assignMember($name, $value),
            'stores' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->stores = new \CommercetoolsSDK\Collections\Store\KeyReferenceArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Store\KeyReference::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
