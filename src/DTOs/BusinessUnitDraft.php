<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    AssociateDraftArray, BaseAddressArray, CustomerGroupAssignmentDraftArray, Integers, StoreResourceIdentifierArray
};
use \CommercetoolsSDK\Enums\{
    BusinessUnitApprovalRuleMode, BusinessUnitAssociateMode, BusinessUnitDraftStatus, BusinessUnitStoreMode,
    BusinessUnitType
};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class BusinessUnitDraft extends DTO
{
    public BaseAddressArray $addresses;

    public BusinessUnitApprovalRuleMode $approvalRuleMode;

    public BusinessUnitAssociateMode $associateMode;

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

    public Integers $shippingAddresses;

    public BusinessUnitDraftStatus $status;

    public BusinessUnitStoreMode $storeMode;

    public StoreResourceIdentifierArray $stores;

    #[Required]
    public BusinessUnitType $unitType;
}
