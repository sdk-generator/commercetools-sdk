<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\Strings;
use \CommercetoolsSDK\Enums\ProductCatalogModel;
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class Project extends DTO
{
    public BusinessUnitConfiguration $businessUnits;

    #[Required]
    public CartsConfiguration $carts;

    #[Required]
    public Strings $countries;

    #[Required]
    public string $createdAt;

    #[Required]
    public Strings $currencies;

    #[Required]
    public DiscountsConfiguration $discounts;

    public ExternalOAuth $externalOAuth;

    #[Required]
    public InventoryConfiguration $inventory;

    #[Required]
    public string $key;

    #[Required]
    public Strings $languages;

    #[Required]
    public MessagesConfiguration $messages;

    #[Required]
    public string $name;

    public ProductCatalogModel $productCatalogModel;

    public SearchIndexingConfiguration $searchIndexing;

    #[Discriminator('type', ['CartClassification' => CartClassificationType::class, 'CartScore' => CartScoreType::class, 'CartValue' => CartValueType::class])]
    public CartClassificationType|CartScoreType|CartValueType $shippingRateInputType;

    public ShoppingListsConfiguration $shoppingLists;

    public string $trialUntil;

    #[Required]
    public int $version;
}
