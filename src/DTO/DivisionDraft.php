<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\{
    DivisionDraftAddresses, DivisionDraftAssociates, DivisionDraftCustomerGroupAssignments, DivisionDraftStores,
    Integers
};
use \CommercetoolsSDK\Enums\{ApprovalRuleStatus, BusinessUnitApprovalRuleMode, BusinessUnitStoreMode, BusinessUnitType};
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class DivisionDraft extends DTO
{
    public DivisionDraftAddresses $addresses;

    public BusinessUnitApprovalRuleMode $approvalRuleMode;

    public BusinessUnitApprovalRuleMode $associateMode;

    #[Items(max: 2000)]
    public DivisionDraftAssociates $associates;

    public Integers $billingAddresses;

    public string $contactEmail;

    public CustomFieldsDraft $custom;

    public DivisionDraftCustomerGroupAssignments $customerGroupAssignments;

    public int $defaultBillingAddress;

    public int $defaultShippingAddress;

    #[Required, Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    #[Required]
    public string $name;

    #[Required]
    public BusinessUnitResourceIdentifier $parentUnit;

    public Integers $shippingAddresses;

    public ApprovalRuleStatus $status;

    public BusinessUnitStoreMode $storeMode;

    public DivisionDraftStores $stores;

    #[Required]
    public BusinessUnitType $unitType;
}
