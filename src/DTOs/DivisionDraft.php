<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    DivisionDraftAddresses, DivisionDraftAssociates, DivisionDraftCustomerGroupAssignments, DivisionDraftStores,
    Integers
};
use \CommercetoolsSDK\Enums\{ApprovalRuleMode, AssociateMode, BusinessUnitType, Status2, StoreMode};
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class DivisionDraft extends DTO
{
    public DivisionDraftAddresses $addresses;

    public ApprovalRuleMode $approvalRuleMode;

    public AssociateMode $associateMode;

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

    public Status2 $status;

    public StoreMode $storeMode;

    public DivisionDraftStores $stores;

    #[Required]
    public BusinessUnitType $unitType;
}
