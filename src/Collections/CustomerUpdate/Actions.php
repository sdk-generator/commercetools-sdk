<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\CustomerUpdate;

use \CommercetoolsSDK\DTOs\{
    CustomerAddAddressAction, CustomerAddBillingAddressIdAction, CustomerAddCustomerGroupAssignmentAction,
    CustomerAddShippingAddressIdAction, CustomerAddStoreAction, CustomerChangeAddressAction, CustomerChangeEmailAction,
    CustomerRemoveAddressAction, CustomerRemoveBillingAddressIdAction, CustomerRemoveCustomerGroupAssignmentAction,
    CustomerRemoveShippingAddressIdAction, CustomerRemoveStoreAction, CustomerSetAddressCustomFieldAction,
    CustomerSetAddressCustomTypeAction, CustomerSetAuthenticationModeAction, CustomerSetCompanyNameAction,
    CustomerSetCustomFieldAction, CustomerSetCustomTypeAction, CustomerSetCustomerGroupAction,
    CustomerSetCustomerGroupAssignmentsAction, CustomerSetCustomerNumberAction, CustomerSetDateOfBirthAction,
    CustomerSetDefaultBillingAddressAction, CustomerSetDefaultShippingAddressAction, CustomerSetExternalIdAction,
    CustomerSetFirstNameAction, CustomerSetKeyAction, CustomerSetLastNameAction, CustomerSetLocaleAction,
    CustomerSetMiddleNameAction, CustomerSetSalutationAction, CustomerSetStoresAction, CustomerSetTitleAction,
    CustomerSetVatIdAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['addAddress' => CustomerAddAddressAction::class, 'addBillingAddressId' => CustomerAddBillingAddressIdAction::class, 'addCustomerGroupAssignment' => CustomerAddCustomerGroupAssignmentAction::class, 'addShippingAddressId' => CustomerAddShippingAddressIdAction::class, 'addStore' => CustomerAddStoreAction::class, 'changeAddress' => CustomerChangeAddressAction::class, 'changeEmail' => CustomerChangeEmailAction::class, 'removeAddress' => CustomerRemoveAddressAction::class, 'removeBillingAddressId' => CustomerRemoveBillingAddressIdAction::class, 'removeCustomerGroupAssignment' => CustomerRemoveCustomerGroupAssignmentAction::class, 'removeShippingAddressId' => CustomerRemoveShippingAddressIdAction::class, 'removeStore' => CustomerRemoveStoreAction::class, 'setAddressCustomField' => CustomerSetAddressCustomFieldAction::class, 'setAddressCustomType' => CustomerSetAddressCustomTypeAction::class, 'setAuthenticationMode' => CustomerSetAuthenticationModeAction::class, 'setCompanyName' => CustomerSetCompanyNameAction::class, 'setCustomField' => CustomerSetCustomFieldAction::class, 'setCustomType' => CustomerSetCustomTypeAction::class, 'setCustomerGroup' => CustomerSetCustomerGroupAction::class, 'setCustomerGroupAssignments' => CustomerSetCustomerGroupAssignmentsAction::class, 'setCustomerNumber' => CustomerSetCustomerNumberAction::class, 'setDateOfBirth' => CustomerSetDateOfBirthAction::class, 'setDefaultBillingAddress' => CustomerSetDefaultBillingAddressAction::class, 'setDefaultShippingAddress' => CustomerSetDefaultShippingAddressAction::class, 'setExternalId' => CustomerSetExternalIdAction::class, 'setFirstName' => CustomerSetFirstNameAction::class, 'setKey' => CustomerSetKeyAction::class, 'setLastName' => CustomerSetLastNameAction::class, 'setLocale' => CustomerSetLocaleAction::class, 'setMiddleName' => CustomerSetMiddleNameAction::class, 'setSalutation' => CustomerSetSalutationAction::class, 'setStores' => CustomerSetStoresAction::class, 'setTitle' => CustomerSetTitleAction::class, 'setVatId' => CustomerSetVatIdAction::class])]
    protected CustomerAddAddressAction|CustomerAddBillingAddressIdAction|CustomerAddCustomerGroupAssignmentAction|CustomerAddShippingAddressIdAction|CustomerAddStoreAction|CustomerChangeAddressAction|CustomerChangeEmailAction|CustomerRemoveAddressAction|CustomerRemoveBillingAddressIdAction|CustomerRemoveCustomerGroupAssignmentAction|CustomerRemoveShippingAddressIdAction|CustomerRemoveStoreAction|CustomerSetAddressCustomFieldAction|CustomerSetAddressCustomTypeAction|CustomerSetAuthenticationModeAction|CustomerSetCompanyNameAction|CustomerSetCustomFieldAction|CustomerSetCustomTypeAction|CustomerSetCustomerGroupAction|CustomerSetCustomerGroupAssignmentsAction|CustomerSetCustomerNumberAction|CustomerSetDateOfBirthAction|CustomerSetDefaultBillingAddressAction|CustomerSetDefaultShippingAddressAction|CustomerSetExternalIdAction|CustomerSetFirstNameAction|CustomerSetKeyAction|CustomerSetLastNameAction|CustomerSetLocaleAction|CustomerSetMiddleNameAction|CustomerSetSalutationAction|CustomerSetStoresAction|CustomerSetTitleAction|CustomerSetVatIdAction $type;
}
