<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\MyCustomerUpdate;

use \CommercetoolsSDK\DTOs\{
    MyCustomerAddAddressAction, MyCustomerAddBillingAddressIdAction, MyCustomerAddShippingAddressIdAction,
    MyCustomerChangeAddressAction, MyCustomerChangeEmailAction, MyCustomerRemoveAddressAction,
    MyCustomerRemoveBillingAddressIdAction, MyCustomerRemoveShippingAddressIdAction, MyCustomerSetCompanyNameAction,
    MyCustomerSetCustomFieldAction, MyCustomerSetCustomTypeAction, MyCustomerSetDateOfBirthAction,
    MyCustomerSetDefaultBillingAddressAction, MyCustomerSetDefaultShippingAddressAction, MyCustomerSetFirstNameAction,
    MyCustomerSetLastNameAction, MyCustomerSetLocaleAction, MyCustomerSetMiddleNameAction,
    MyCustomerSetSalutationAction, MyCustomerSetTitleAction, MyCustomerSetVatIdAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['addAddress' => MyCustomerAddAddressAction::class, 'addBillingAddressId' => MyCustomerAddBillingAddressIdAction::class, 'addShippingAddressId' => MyCustomerAddShippingAddressIdAction::class, 'changeAddress' => MyCustomerChangeAddressAction::class, 'changeEmail' => MyCustomerChangeEmailAction::class, 'removeAddress' => MyCustomerRemoveAddressAction::class, 'removeBillingAddressId' => MyCustomerRemoveBillingAddressIdAction::class, 'removeShippingAddressId' => MyCustomerRemoveShippingAddressIdAction::class, 'setCompanyName' => MyCustomerSetCompanyNameAction::class, 'setCustomField' => MyCustomerSetCustomFieldAction::class, 'setCustomType' => MyCustomerSetCustomTypeAction::class, 'setDateOfBirth' => MyCustomerSetDateOfBirthAction::class, 'setDefaultBillingAddress' => MyCustomerSetDefaultBillingAddressAction::class, 'setDefaultShippingAddress' => MyCustomerSetDefaultShippingAddressAction::class, 'setFirstName' => MyCustomerSetFirstNameAction::class, 'setLastName' => MyCustomerSetLastNameAction::class, 'setLocale' => MyCustomerSetLocaleAction::class, 'setMiddleName' => MyCustomerSetMiddleNameAction::class, 'setSalutation' => MyCustomerSetSalutationAction::class, 'setTitle' => MyCustomerSetTitleAction::class, 'setVatId' => MyCustomerSetVatIdAction::class])]
    protected MyCustomerAddAddressAction|MyCustomerAddBillingAddressIdAction|MyCustomerAddShippingAddressIdAction|MyCustomerChangeAddressAction|MyCustomerChangeEmailAction|MyCustomerRemoveAddressAction|MyCustomerRemoveBillingAddressIdAction|MyCustomerRemoveShippingAddressIdAction|MyCustomerSetCompanyNameAction|MyCustomerSetCustomFieldAction|MyCustomerSetCustomTypeAction|MyCustomerSetDateOfBirthAction|MyCustomerSetDefaultBillingAddressAction|MyCustomerSetDefaultShippingAddressAction|MyCustomerSetFirstNameAction|MyCustomerSetLastNameAction|MyCustomerSetLocaleAction|MyCustomerSetMiddleNameAction|MyCustomerSetSalutationAction|MyCustomerSetTitleAction|MyCustomerSetVatIdAction $type;
}
