<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\BusinessUnitUpdate;

use \CommercetoolsSDK\DTOs\{
    BusinessUnitAddAddressAction, BusinessUnitAddAssociateAction, BusinessUnitAddBillingAddressIdAction,
    BusinessUnitAddCustomerGroupAssignmentAction, BusinessUnitAddShippingAddressIdAction, BusinessUnitAddStoreAction,
    BusinessUnitChangeAddressAction, BusinessUnitChangeApprovalRuleModeAction, BusinessUnitChangeAssociateAction,
    BusinessUnitChangeAssociateModeAction, BusinessUnitChangeNameAction, BusinessUnitChangeParentUnitAction,
    BusinessUnitChangeStatusAction, BusinessUnitRemoveAddressAction, BusinessUnitRemoveAssociateAction,
    BusinessUnitRemoveBillingAddressIdAction, BusinessUnitRemoveCustomerGroupAssignmentAction,
    BusinessUnitRemoveShippingAddressIdAction, BusinessUnitRemoveStoreAction, BusinessUnitSetAddressCustomFieldAction,
    BusinessUnitSetAddressCustomTypeAction, BusinessUnitSetAssociatesAction, BusinessUnitSetContactEmailAction,
    BusinessUnitSetCustomFieldAction, BusinessUnitSetCustomTypeAction, BusinessUnitSetCustomerGroupAssignmentsAction,
    BusinessUnitSetDefaultBillingAddressAction, BusinessUnitSetDefaultShippingAddressAction,
    BusinessUnitSetStoreModeAction, BusinessUnitSetStoresAction, BusinessUnitSetUnitTypeAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['addAddress' => BusinessUnitAddAddressAction::class, 'addAssociate' => BusinessUnitAddAssociateAction::class, 'addBillingAddressId' => BusinessUnitAddBillingAddressIdAction::class, 'addCustomerGroupAssignment' => BusinessUnitAddCustomerGroupAssignmentAction::class, 'addShippingAddressId' => BusinessUnitAddShippingAddressIdAction::class, 'addStore' => BusinessUnitAddStoreAction::class, 'changeAddress' => BusinessUnitChangeAddressAction::class, 'changeApprovalRuleMode' => BusinessUnitChangeApprovalRuleModeAction::class, 'changeAssociate' => BusinessUnitChangeAssociateAction::class, 'changeAssociateMode' => BusinessUnitChangeAssociateModeAction::class, 'changeName' => BusinessUnitChangeNameAction::class, 'changeParentUnit' => BusinessUnitChangeParentUnitAction::class, 'changeStatus' => BusinessUnitChangeStatusAction::class, 'removeAddress' => BusinessUnitRemoveAddressAction::class, 'removeAssociate' => BusinessUnitRemoveAssociateAction::class, 'removeBillingAddressId' => BusinessUnitRemoveBillingAddressIdAction::class, 'removeCustomerGroupAssignment' => BusinessUnitRemoveCustomerGroupAssignmentAction::class, 'removeShippingAddressId' => BusinessUnitRemoveShippingAddressIdAction::class, 'removeStore' => BusinessUnitRemoveStoreAction::class, 'setAddressCustomField' => BusinessUnitSetAddressCustomFieldAction::class, 'setAddressCustomType' => BusinessUnitSetAddressCustomTypeAction::class, 'setAssociates' => BusinessUnitSetAssociatesAction::class, 'setContactEmail' => BusinessUnitSetContactEmailAction::class, 'setCustomField' => BusinessUnitSetCustomFieldAction::class, 'setCustomType' => BusinessUnitSetCustomTypeAction::class, 'setCustomerGroupAssignments' => BusinessUnitSetCustomerGroupAssignmentsAction::class, 'setDefaultBillingAddress' => BusinessUnitSetDefaultBillingAddressAction::class, 'setDefaultShippingAddress' => BusinessUnitSetDefaultShippingAddressAction::class, 'setStoreMode' => BusinessUnitSetStoreModeAction::class, 'setStores' => BusinessUnitSetStoresAction::class, 'setUnitType' => BusinessUnitSetUnitTypeAction::class])]
    protected BusinessUnitAddAddressAction|BusinessUnitAddAssociateAction|BusinessUnitAddBillingAddressIdAction|BusinessUnitAddCustomerGroupAssignmentAction|BusinessUnitAddShippingAddressIdAction|BusinessUnitAddStoreAction|BusinessUnitChangeAddressAction|BusinessUnitChangeApprovalRuleModeAction|BusinessUnitChangeAssociateAction|BusinessUnitChangeAssociateModeAction|BusinessUnitChangeNameAction|BusinessUnitChangeParentUnitAction|BusinessUnitChangeStatusAction|BusinessUnitRemoveAddressAction|BusinessUnitRemoveAssociateAction|BusinessUnitRemoveBillingAddressIdAction|BusinessUnitRemoveCustomerGroupAssignmentAction|BusinessUnitRemoveShippingAddressIdAction|BusinessUnitRemoveStoreAction|BusinessUnitSetAddressCustomFieldAction|BusinessUnitSetAddressCustomTypeAction|BusinessUnitSetAssociatesAction|BusinessUnitSetContactEmailAction|BusinessUnitSetCustomFieldAction|BusinessUnitSetCustomTypeAction|BusinessUnitSetCustomerGroupAssignmentsAction|BusinessUnitSetDefaultBillingAddressAction|BusinessUnitSetDefaultShippingAddressAction|BusinessUnitSetStoreModeAction|BusinessUnitSetStoresAction|BusinessUnitSetUnitTypeAction $type;
}
