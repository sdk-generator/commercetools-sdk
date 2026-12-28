<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\MyPaymentUpdate;

use \CommercetoolsSDK\DTOs\{
    MyPaymentAddTransactionAction, MyPaymentChangeAmountPlannedAction, MyPaymentSetCustomFieldAction,
    MyPaymentSetMethodInfoCustomFieldAction, MyPaymentSetMethodInfoCustomTypeAction,
    MyPaymentSetMethodInfoInterfaceAccountAction, MyPaymentSetMethodInfoInterfaceAction,
    MyPaymentSetMethodInfoMethodAction, MyPaymentSetMethodInfoNameAction, MyPaymentSetTransactionCustomFieldAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['addTransaction' => MyPaymentAddTransactionAction::class, 'changeAmountPlanned' => MyPaymentChangeAmountPlannedAction::class, 'setCustomField' => MyPaymentSetCustomFieldAction::class, 'setMethodInfoCustomField' => MyPaymentSetMethodInfoCustomFieldAction::class, 'setMethodInfoCustomType' => MyPaymentSetMethodInfoCustomTypeAction::class, 'setMethodInfoInterface' => MyPaymentSetMethodInfoInterfaceAction::class, 'setMethodInfoInterfaceAccount' => MyPaymentSetMethodInfoInterfaceAccountAction::class, 'setMethodInfoMethod' => MyPaymentSetMethodInfoMethodAction::class, 'setMethodInfoName' => MyPaymentSetMethodInfoNameAction::class, 'setTransactionCustomField' => MyPaymentSetTransactionCustomFieldAction::class])]
    protected MyPaymentAddTransactionAction|MyPaymentChangeAmountPlannedAction|MyPaymentSetCustomFieldAction|MyPaymentSetMethodInfoCustomFieldAction|MyPaymentSetMethodInfoCustomTypeAction|MyPaymentSetMethodInfoInterfaceAccountAction|MyPaymentSetMethodInfoInterfaceAction|MyPaymentSetMethodInfoMethodAction|MyPaymentSetMethodInfoNameAction|MyPaymentSetTransactionCustomFieldAction $type;
}
