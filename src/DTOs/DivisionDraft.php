<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    AssociateDraftArray, BaseAddressArray, CustomerGroupAssignmentDraftArray, Integers, StoreResourceIdentifierArray
};
use \CommercetoolsSDK\Enums\{
    BusinessUnitDraftStatus, BusinessUnitType, CompanyApprovalRuleMode, DivisionAssociateMode, DivisionStoreMode
};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class DivisionDraft extends DTO
{
    public BaseAddressArray $addresses;

    public CompanyApprovalRuleMode $approvalRuleMode;

    public DivisionAssociateMode $associateMode;

    #[Length(max: 2000)]
    public AssociateDraftArray $associates;

    public Integers $billingAddresses;

    public string $contactEmail;

    public CustomFieldsDraft $custom;

    public CustomerGroupAssignmentDraftArray $customerGroupAssignments;

    public int $defaultBillingAddress;

    public int $defaultShippingAddress;

    #[Required, Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    #[Required]
    public string $name;

    #[Required]
    public BusinessUnitResourceIdentifier $parentUnit;

    public Integers $shippingAddresses;

    public BusinessUnitDraftStatus $status;

    public DivisionStoreMode $storeMode;

    public StoreResourceIdentifierArray $stores;

    #[Required]
    public BusinessUnitType $unitType;
}
