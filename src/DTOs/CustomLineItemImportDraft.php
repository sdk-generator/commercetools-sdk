<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{ItemStateArray, LocalizedString};
use \CommercetoolsSDK\Enums\CustomLineItemDraftPriceMode;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class CustomLineItemImportDraft extends DTO
{
    public CustomFieldsDraft $custom;

    #[Pattern('^[a-zA-Z0-9_-]'), Length(min: 2, max: 256)]
    public string $key;

    #[Required]
    public Money $money;

    #[Required]
    public LocalizedString $name;

    public CustomLineItemDraftPriceMode $priceMode;

    #[Required]
    public int $quantity;

    public ItemShippingDetailsDraft $shippingDetails;

    #[Required]
    public string $slug;

    public ItemStateArray $state;

    public TaxCategoryResourceIdentifier $taxCategory;

    public TaxRate $taxRate;

    public TaxedPriceDraft $taxedPrice;
}
