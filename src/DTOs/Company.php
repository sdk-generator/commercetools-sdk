<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    CompanyAddresses, CompanyAssociates, CompanyCustomerGroupAssignments, CompanyInheritedAssociates,
    CompanyInheritedStores, CompanyStores, Strings
};
use \CommercetoolsSDK\Enums\{
    BusinessUnitAssociateMode, BusinessUnitStatus, BusinessUnitStoreMode, BusinessUnitType, CompanyApprovalRuleMode
};
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Company extends DTO
{
    #[Required]
    public CompanyAddresses $addresses;

    #[Required]
    public CompanyApprovalRuleMode $approvalRuleMode;

    #[Required]
    public BusinessUnitAssociateMode $associateMode;

    #[Required, Items(max: 2000)]
    public CompanyAssociates $associates;

    #[Required]
    public Strings $billingAddressIds;

    public string $contactEmail;

    #[Required]
    public string $createdAt;

    public CreatedBy $createdBy;

    public CustomFields $custom;

    public CompanyCustomerGroupAssignments $customerGroupAssignments;

    public string $defaultBillingAddressId;

    public string $defaultShippingAddressId;

    #[Required]
    public string $id;

    public CompanyInheritedAssociates $inheritedAssociates;

    public CompanyInheritedStores $inheritedStores;

    #[Required, Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    #[Required]
    public string $lastModifiedAt;

    public LastModifiedBy $lastModifiedBy;

    #[Required]
    public string $name;

    public BusinessUnitKeyReference $parentUnit;

    #[Required]
    public Strings $shippingAddressIds;

    #[Required]
    public BusinessUnitStatus $status;

    #[Required]
    public BusinessUnitStoreMode $storeMode;

    public CompanyStores $stores;

    #[Required]
    public BusinessUnitKeyReference $topLevelUnit;

    #[Required]
    public BusinessUnitType $unitType;

    #[Required]
    public int $version;
}
