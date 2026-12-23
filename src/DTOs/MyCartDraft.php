<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{MyCartDraftItemShippingAddresses, MyCartDraftLineItems, Strings};
use \CommercetoolsSDK\Enums\{InventoryMode, ShippingMode, TaxMode};
use \SDKRuntime\Attributes\{Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class MyCartDraft extends DTO
{
    public BaseAddress $billingAddress;

    public BusinessUnitResourceIdentifier $businessUnit;

    #[Pattern('^[A-Z]{2}$')]
    public string $country;

    #[Required, Pattern('^[A-Z]{3}0?$')]
    public string $currency;

    public CustomFieldsDraft $custom;

    public string $customerEmail;

    #[Range(min: 1, max: 365250)]
    public int $deleteDaysAfterLastModification;

    public Strings $discountCodes;

    public InventoryMode $inventoryMode;

    public MyCartDraftItemShippingAddresses $itemShippingAddresses;

    public MyCartDraftLineItems $lineItems;

    public string $locale;

    public BaseAddress $shippingAddress;

    public ShippingMethodResourceIdentifier $shippingMethod;

    public ShippingMode $shippingMode;

    public StoreResourceIdentifier $store;

    public TaxMode $taxMode;
}
