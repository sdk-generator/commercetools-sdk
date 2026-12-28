<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{LocalizedString, ShoppingListLineItemDraftArray, TextLineItemDraftArray};
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class MyShoppingListDraft extends DTO
{
    public CustomFieldsDraft $custom;

    #[Range(min: 1, max: 365250)]
    public int $deleteDaysAfterLastModification;

    public LocalizedString $description;

    public ShoppingListLineItemDraftArray $lineItems;

    #[Required]
    public LocalizedString $name;

    public StoreResourceIdentifier $store;

    public TextLineItemDraftArray $textLineItems;
}
