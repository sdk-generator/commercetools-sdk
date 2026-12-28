<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\PaymentMethodUpdate;

use \CommercetoolsSDK\DTOs\{
    PaymentMethodSetCustomFieldAction, PaymentMethodSetCustomTypeAction, PaymentMethodSetDefaultAction,
    PaymentMethodSetInterfaceAccountAction, PaymentMethodSetKeyAction, PaymentMethodSetMethodAction,
    PaymentMethodSetNameAction, PaymentMethodSetPaymentInterfaceAction, PaymentMethodSetPaymentMethodStatusAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['setCustomField' => PaymentMethodSetCustomFieldAction::class, 'setCustomType' => PaymentMethodSetCustomTypeAction::class, 'setDefault' => PaymentMethodSetDefaultAction::class, 'setInterfaceAccount' => PaymentMethodSetInterfaceAccountAction::class, 'setKey' => PaymentMethodSetKeyAction::class, 'setMethod' => PaymentMethodSetMethodAction::class, 'setName' => PaymentMethodSetNameAction::class, 'setPaymentInterface' => PaymentMethodSetPaymentInterfaceAction::class, 'setPaymentMethodStatus' => PaymentMethodSetPaymentMethodStatusAction::class])]
    protected PaymentMethodSetCustomFieldAction|PaymentMethodSetCustomTypeAction|PaymentMethodSetDefaultAction|PaymentMethodSetInterfaceAccountAction|PaymentMethodSetKeyAction|PaymentMethodSetMethodAction|PaymentMethodSetNameAction|PaymentMethodSetPaymentInterfaceAction|PaymentMethodSetPaymentMethodStatusAction $type;
}
