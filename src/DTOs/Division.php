<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    DivisionAddresses, DivisionAssociates, DivisionCustomerGroupAssignments, DivisionInheritedAssociates,
    DivisionInheritedStores, DivisionStores, Strings
};
use \CommercetoolsSDK\Enums\{
    BusinessUnitStatus, BusinessUnitType, DivisionApprovalRuleMode, DivisionAssociateMode, DivisionStoreMode
};
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Division extends DTO
{
    #[Required]
    public DivisionAddresses $addresses;

    #[Required]
    public DivisionApprovalRuleMode $approvalRuleMode;

    #[Required]
    public DivisionAssociateMode $associateMode;

    #[Required, Items(max: 2000)]
    public DivisionAssociates $associates;

    #[Required]
    public Strings $billingAddressIds;

    public string $contactEmail;

    #[Required]
    public string $createdAt;

    public CreatedBy $createdBy;

    public CustomFields $custom;

    public DivisionCustomerGroupAssignments $customerGroupAssignments;

    public string $defaultBillingAddressId;

    public string $defaultShippingAddressId;

    #[Required]
    public string $id;

    public DivisionInheritedAssociates $inheritedAssociates;

    public DivisionInheritedStores $inheritedStores;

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

    public DivisionStores $stores;

    #[Required]
    public BusinessUnitKeyReference $topLevelUnit;

    #[Required]
    public BusinessUnitType $unitType;

    #[Required]
    public int $version;
}
