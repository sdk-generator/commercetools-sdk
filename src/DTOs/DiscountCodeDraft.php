<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{CartDiscountResourceIdentifierArray, LocalizedString, Strings};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class DiscountCodeDraft extends DTO
{
    #[Required, Length(min: 1, max: 10)]
    public CartDiscountResourceIdentifierArray $cartDiscounts;

    public string $cartPredicate;

    #[Required]
    public string $code;

    public CustomFieldsDraft $custom;

    public LocalizedString $description;

    public Strings $groups;

    public bool $isActive;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public int $maxApplications;

    public int $maxApplicationsPerCustomer;

    public LocalizedString $name;

    public string $validFrom;

    public string $validUntil;
}
