<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    AddressArray, AssociateArray, CustomerGroupAssignmentArray, InheritedAssociateArray, StoreKeyReferenceArray, Strings
};
use \CommercetoolsSDK\Enums\{
    BusinessUnitStatus, BusinessUnitType, CompanyApprovalRuleMode, DivisionAssociateMode, DivisionStoreMode
};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Division extends DTO
{
    #[Required]
    public AddressArray $addresses;

    #[Required]
    public CompanyApprovalRuleMode $approvalRuleMode;

    #[Required]
    public DivisionAssociateMode $associateMode;

    #[Required, Length(max: 2000)]
    public AssociateArray $associates;

    #[Required]
    public Strings $billingAddressIds;

    public string $contactEmail;

    #[Required]
    public string $createdAt;

    public CreatedBy $createdBy;

    public CustomFields $custom;

    public CustomerGroupAssignmentArray $customerGroupAssignments;

    public string $defaultBillingAddressId;

    public string $defaultShippingAddressId;

    #[Required]
    public string $id;

    public InheritedAssociateArray $inheritedAssociates;

    public StoreKeyReferenceArray $inheritedStores;

    #[Required, Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    #[Required]
    public string $lastModifiedAt;

    public LastModifiedBy $lastModifiedBy;

    #[Required]
    public string $name;

    #[Required]
    public BusinessUnitKeyReference $parentUnit;

    #[Required]
    public Strings $shippingAddressIds;

    #[Required]
    public BusinessUnitStatus $status;

    #[Required]
    public DivisionStoreMode $storeMode;

    public StoreKeyReferenceArray $stores;

    #[Required]
    public BusinessUnitKeyReference $topLevelUnit;

    #[Required]
    public BusinessUnitType $unitType;

    #[Required]
    public int $version;
}
