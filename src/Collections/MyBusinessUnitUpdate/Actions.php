<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\MyBusinessUnitUpdate;

use \CommercetoolsSDK\DTOs\{
    MyBusinessUnitAddAddressAction, MyBusinessUnitAddBillingAddressIdAction, MyBusinessUnitAddShippingAddressIdAction,
    MyBusinessUnitChangeAddressAction, MyBusinessUnitChangeAssociateAction, MyBusinessUnitChangeNameAction,
    MyBusinessUnitChangeParentUnitAction, MyBusinessUnitRemoveAddressAction, MyBusinessUnitRemoveAssociateAction,
    MyBusinessUnitRemoveBillingAddressIdAction, MyBusinessUnitRemoveShippingAddressIdAction,
    MyBusinessUnitSetAddressCustomFieldAction, MyBusinessUnitSetAddressCustomTypeAction,
    MyBusinessUnitSetContactEmailAction, MyBusinessUnitSetCustomFieldAction, MyBusinessUnitSetCustomTypeAction,
    MyBusinessUnitSetDefaultBillingAddressAction, MyBusinessUnitSetDefaultShippingAddressAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['addAddress' => MyBusinessUnitAddAddressAction::class, 'addBillingAddressId' => MyBusinessUnitAddBillingAddressIdAction::class, 'addShippingAddressId' => MyBusinessUnitAddShippingAddressIdAction::class, 'changeAddress' => MyBusinessUnitChangeAddressAction::class, 'changeAssociate' => MyBusinessUnitChangeAssociateAction::class, 'changeName' => MyBusinessUnitChangeNameAction::class, 'changeParentUnit' => MyBusinessUnitChangeParentUnitAction::class, 'removeAddress' => MyBusinessUnitRemoveAddressAction::class, 'removeAssociate' => MyBusinessUnitRemoveAssociateAction::class, 'removeBillingAddressId' => MyBusinessUnitRemoveBillingAddressIdAction::class, 'removeShippingAddressId' => MyBusinessUnitRemoveShippingAddressIdAction::class, 'setAddressCustomField' => MyBusinessUnitSetAddressCustomFieldAction::class, 'setAddressCustomType' => MyBusinessUnitSetAddressCustomTypeAction::class, 'setContactEmail' => MyBusinessUnitSetContactEmailAction::class, 'setCustomField' => MyBusinessUnitSetCustomFieldAction::class, 'setCustomType' => MyBusinessUnitSetCustomTypeAction::class, 'setDefaultBillingAddress' => MyBusinessUnitSetDefaultBillingAddressAction::class, 'setDefaultShippingAddress' => MyBusinessUnitSetDefaultShippingAddressAction::class])]
    protected MyBusinessUnitAddAddressAction|MyBusinessUnitAddBillingAddressIdAction|MyBusinessUnitAddShippingAddressIdAction|MyBusinessUnitChangeAddressAction|MyBusinessUnitChangeAssociateAction|MyBusinessUnitChangeNameAction|MyBusinessUnitChangeParentUnitAction|MyBusinessUnitRemoveAddressAction|MyBusinessUnitRemoveAssociateAction|MyBusinessUnitRemoveBillingAddressIdAction|MyBusinessUnitRemoveShippingAddressIdAction|MyBusinessUnitSetAddressCustomFieldAction|MyBusinessUnitSetAddressCustomTypeAction|MyBusinessUnitSetContactEmailAction|MyBusinessUnitSetCustomFieldAction|MyBusinessUnitSetCustomTypeAction|MyBusinessUnitSetDefaultBillingAddressAction|MyBusinessUnitSetDefaultShippingAddressAction $type;
}
