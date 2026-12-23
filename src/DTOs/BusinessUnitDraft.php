<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    BusinessUnitDraftAddresses, BusinessUnitDraftAssociates, BusinessUnitDraftCustomerGroupAssignments,
    BusinessUnitDraftStores, Integers
};
use \CommercetoolsSDK\Enums\{
    BusinessUnitApprovalRuleMode, BusinessUnitAssociateMode, BusinessUnitDraftStatus, BusinessUnitStoreMode,
    BusinessUnitType
};
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class BusinessUnitDraft extends DTO
{
    public BusinessUnitDraftAddresses $addresses;

    public BusinessUnitApprovalRuleMode $approvalRuleMode;

    public BusinessUnitAssociateMode $associateMode;

    #[Items(max: 2000)]
    public BusinessUnitDraftAssociates $associates;

    public Integers $billingAddresses;

    public string $contactEmail;

    public CustomFieldsDraft $custom;

    public BusinessUnitDraftCustomerGroupAssignments $customerGroupAssignments;

    public int $defaultBillingAddress;

    public int $defaultShippingAddress;

    #[Required, Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    #[Required]
    public string $name;

    public Integers $shippingAddresses;

    public BusinessUnitDraftStatus $status;

    public BusinessUnitStoreMode $storeMode;

    public BusinessUnitDraftStores $stores;

    #[Required]
    public BusinessUnitType $unitType;
}
