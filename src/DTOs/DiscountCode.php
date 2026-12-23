<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    DiscountCodeCartDiscounts, DiscountCodeReferences, DiscountCodeStores, LocalizedString, Strings
};
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class DiscountCode extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $id;

    #[Required]
    public string $lastModifiedAt;

    #[Required]
    public int $version;

    public int $applicationVersion;

    #[Required, Items(min: 1, max: 10)]
    public DiscountCodeCartDiscounts $cartDiscounts;

    public string $cartPredicate;

    #[Required]
    public string $code;

    public CreatedBy $createdBy;

    public CustomFields $custom;

    public LocalizedString $description;

    #[Required]
    public Strings $groups;

    #[Required]
    public bool $isActive;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public LastModifiedBy $lastModifiedBy;

    public int $maxApplications;

    public int $maxApplicationsPerCustomer;

    public LocalizedString $name;

    #[Required]
    public DiscountCodeReferences $references;

    #[Required]
    public DiscountCodeStores $stores;

    public string $validFrom;

    public string $validUntil;
}
