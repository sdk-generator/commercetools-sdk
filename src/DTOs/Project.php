<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class Project extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'carts',
        'countries',
        'createdAt',
        'currencies',
        'discounts',
        'inventory',
        'key',
        'languages',
        'messages',
        'name',
        'version',
    ];

    public \CommercetoolsSDK\DTOs\BusinessUnit\Configuration $businessUnits;
    public \CommercetoolsSDK\DTOs\CartsConfiguration $carts;
    /**
     * Country code of the geographic location.
     */
    public \CommercetoolsSDK\Collections\StoreCountriesArray $countries;
    /**
     * Date and time (UTC) the Project was initially created.
     * Format: date-time
     */
    public string $createdAt;
    /**
     * Currency code of the country. A Project must have at least one currency.
     */
    public \CommercetoolsSDK\Collections\CurrenciesArray $currencies;
    public \CommercetoolsSDK\DTOs\DiscountsConfiguration $discounts;
    public \CommercetoolsSDK\DTOs\External\OAuth $externalOAuth;
    public \CommercetoolsSDK\DTOs\InventoryConfiguration $inventory;
    /**
     * User-defined unique identifier of the Project.
     */
    public string $key;
    /**
     * Language of the country. A Project must have at least one language.
     */
    public \TypedArray\StringArray $languages;
    public \CommercetoolsSDK\DTOs\MessagesConfiguration $messages;
    /**
     * Name of the Project.
     */
    public string $name;
    /**
     * Determines how Product Variants are managed in the Project.
     *
     * The `x-catalog-model` request header can override the effective Catalog model for a single request to resources that resolve Variant data, such as Carts, Orders, and Shopping Lists, independent of the Project's configured Catalog model. Use it during [migration](/guides/migration-guides/modular-catalog-migration) to test Modular Catalog behavior on selected requests before changing the Project's configured Catalog model. It is intended as a migration aid, not as a permanent substitute for the Project configuration. It has no effect on Product update actions.
     */
    public \CommercetoolsSDK\Enums\CatalogModelEnum $productCatalogModel;
    public \CommercetoolsSDK\DTOs\Search\IndexingConfiguration $searchIndexing;
    public \CommercetoolsSDK\DTOs\ShippingRateInputType $shippingRateInputType;
    public \CommercetoolsSDK\DTOs\ShoppingListsConfiguration $shoppingLists;
    /**
     * Date in YYYY-MM format specifying when the trial period for the Project ends. Only present on Projects in trial period.
     */
    public string $trialUntil;
    /**
     * Current version of the Project.
     * Format: int64
     */
    public int $version;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'businessUnits' => $value instanceof \stdClass ? $this->businessUnits = new \CommercetoolsSDK\DTOs\BusinessUnit\Configuration($value) : parent::assignMember($name, $value),
            'carts' => $value instanceof \stdClass ? $this->carts = new \CommercetoolsSDK\DTOs\CartsConfiguration($value) : parent::assignMember($name, $value),
            'countries' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \CommercetoolsSDK\Collections\StoreCountriesArray::class, 'string')) !== null ? $this->countries = $list : parent::assignMember($name, $value),
            'createdAt' => is_string($value) ? $this->createdAt = $value : parent::assignMember($name, $value),
            'currencies' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \CommercetoolsSDK\Collections\CurrenciesArray::class, 'string')) !== null ? $this->currencies = $list : parent::assignMember($name, $value),
            'discounts' => $value instanceof \stdClass ? $this->discounts = new \CommercetoolsSDK\DTOs\DiscountsConfiguration($value) : parent::assignMember($name, $value),
            'externalOAuth' => $value instanceof \stdClass ? $this->externalOAuth = new \CommercetoolsSDK\DTOs\External\OAuth($value) : parent::assignMember($name, $value),
            'inventory' => $value instanceof \stdClass ? $this->inventory = new \CommercetoolsSDK\DTOs\InventoryConfiguration($value) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'languages' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->languages = $list : parent::assignMember($name, $value),
            'messages' => $value instanceof \stdClass ? $this->messages = new \CommercetoolsSDK\DTOs\MessagesConfiguration($value) : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'productCatalogModel' => is_string($value) ? $this->productCatalogModel = \CommercetoolsSDK\Enums\CatalogModelEnum::from($value) : parent::assignMember($name, $value),
            'searchIndexing' => $value instanceof \stdClass ? $this->searchIndexing = new \CommercetoolsSDK\DTOs\Search\IndexingConfiguration($value) : parent::assignMember($name, $value),
            'shippingRateInputType' => $value instanceof \stdClass ? $this->shippingRateInputType = new \CommercetoolsSDK\DTOs\ShippingRateInputType($value) : parent::assignMember($name, $value),
            'shoppingLists' => $value instanceof \stdClass ? $this->shoppingLists = new \CommercetoolsSDK\DTOs\ShoppingListsConfiguration($value) : parent::assignMember($name, $value),
            'trialUntil' => is_string($value) ? $this->trialUntil = $value : parent::assignMember($name, $value),
            'version' => is_int($value) ? $this->version = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
