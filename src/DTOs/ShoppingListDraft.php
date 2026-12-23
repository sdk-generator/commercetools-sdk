<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{LocalizedString, ShoppingListDraftLineItems, ShoppingListDraftTextLineItems};
use \SDKRuntime\Attributes\{Length, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class ShoppingListDraft extends DTO
{
    public string $anonymousId;

    public BusinessUnitResourceIdentifier $businessUnit;

    public CustomFieldsDraft $custom;

    public CustomerResourceIdentifier $customer;

    #[Range(min: 1, max: 365250)]
    public int $deleteDaysAfterLastModification;

    public LocalizedString $description;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public ShoppingListDraftLineItems $lineItems;

    #[Required]
    public LocalizedString $name;

    public LocalizedString $slug;

    public StoreResourceIdentifier $store;

    public ShoppingListDraftTextLineItems $textLineItems;
}
