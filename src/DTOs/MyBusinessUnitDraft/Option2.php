<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\MyBusinessUnitDraft;

use \CommercetoolsSDK\Collections\{Integers, MyDivisionDraftAddresses};
use \CommercetoolsSDK\DTOs\CustomFieldsDraft;
use \CommercetoolsSDK\Enums\BusinessUnitType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Option2 extends DTO
{
    public MyDivisionDraftAddresses $addresses;

    public Integers $billingAddresses;

    public string $contactEmail;

    public CustomFieldsDraft $custom;

    public int $defaultBillingAddress;

    public int $defaultShippingAddress;

    #[Required, Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    #[Required]
    public string $name;

    public Integers $shippingAddresses;

    #[Required]
    public BusinessUnitType $unitType;
}
