<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{LocalizedString, ShoppingListLineItems, ShoppingListTextLineItems};
use \SDKRuntime\Attributes\{Length, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class ShoppingList extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $id;

    #[Required]
    public string $lastModifiedAt;

    #[Required]
    public int $version;

    public string $anonymousId;

    public BusinessUnitKeyReference $businessUnit;

    public CreatedBy $createdBy;

    public CustomFields $custom;

    public CustomerReference $customer;

    #[Range(min: 1, max: 365250)]
    public int $deleteDaysAfterLastModification;

    public LocalizedString $description;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public LastModifiedBy $lastModifiedBy;

    #[Required]
    public ShoppingListLineItems $lineItems;

    #[Required]
    public LocalizedString $name;

    public LocalizedString $slug;

    public StoreKeyReference $store;

    #[Required]
    public ShoppingListTextLineItems $textLineItems;
}
