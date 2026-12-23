<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\LocalizedString;
use \CommercetoolsSDK\Enums\CustomLineItemPriceMode;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class StagedOrderAddCustomLineItemAction extends DTO
{
    #[Required]
    public string $action;

    public CustomFieldsDraft $custom;

    public ExternalTaxRateDraft $externalTaxRate;

    #[Pattern('^[a-zA-Z0-9_-]'), Length(min: 2, max: 256)]
    public string $key;

    #[Required]
    public Money $money;

    #[Required]
    public LocalizedString $name;

    public CustomLineItemPriceMode $priceMode;

    public int $quantity;

    public CustomLineItemRecurrenceInfoDraft $recurrenceInfo;

    public ItemShippingDetailsDraft $shippingDetails;

    #[Required]
    public string $slug;

    public TaxCategoryResourceIdentifier $taxCategory;
}
