<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\PaymentUpdate;

use \CommercetoolsSDK\DTOs\{
    PaymentAddInterfaceInteractionAction, PaymentAddTransactionAction, PaymentChangeAmountPlannedAction,
    PaymentChangeTransactionInteractionIdAction, PaymentChangeTransactionStateAction,
    PaymentChangeTransactionTimestampAction, PaymentSetAmountPaidAction, PaymentSetAmountRefundedAction,
    PaymentSetAnonymousIdAction, PaymentSetAuthorizationAction, PaymentSetCustomFieldAction, PaymentSetCustomTypeAction,
    PaymentSetCustomerAction, PaymentSetExternalIdAction, PaymentSetInterfaceIdAction, PaymentSetKeyAction,
    PaymentSetMethodInfoAction, PaymentSetMethodInfoCustomFieldAction, PaymentSetMethodInfoCustomTypeAction,
    PaymentSetMethodInfoInterfaceAccountAction, PaymentSetMethodInfoInterfaceAction, PaymentSetMethodInfoMethodAction,
    PaymentSetMethodInfoNameAction, PaymentSetMethodInfoTokenAction, PaymentSetStatusInterfaceCodeAction,
    PaymentSetStatusInterfaceTextAction, PaymentSetTransactionCustomFieldAction, PaymentSetTransactionCustomTypeAction,
    PaymentSetTransactionInterfaceIdAction, PaymentTransitionStateAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['addInterfaceInteraction' => PaymentAddInterfaceInteractionAction::class, 'addTransaction' => PaymentAddTransactionAction::class, 'changeAmountPlanned' => PaymentChangeAmountPlannedAction::class, 'changeTransactionInteractionId' => PaymentChangeTransactionInteractionIdAction::class, 'changeTransactionState' => PaymentChangeTransactionStateAction::class, 'changeTransactionTimestamp' => PaymentChangeTransactionTimestampAction::class, 'setAmountPaid' => PaymentSetAmountPaidAction::class, 'setAmountRefunded' => PaymentSetAmountRefundedAction::class, 'setAnonymousId' => PaymentSetAnonymousIdAction::class, 'setAuthorization' => PaymentSetAuthorizationAction::class, 'setCustomField' => PaymentSetCustomFieldAction::class, 'setCustomType' => PaymentSetCustomTypeAction::class, 'setCustomer' => PaymentSetCustomerAction::class, 'setExternalId' => PaymentSetExternalIdAction::class, 'setInterfaceId' => PaymentSetInterfaceIdAction::class, 'setKey' => PaymentSetKeyAction::class, 'setMethodInfo' => PaymentSetMethodInfoAction::class, 'setMethodInfoCustomField' => PaymentSetMethodInfoCustomFieldAction::class, 'setMethodInfoCustomType' => PaymentSetMethodInfoCustomTypeAction::class, 'setMethodInfoInterface' => PaymentSetMethodInfoInterfaceAction::class, 'setMethodInfoInterfaceAccount' => PaymentSetMethodInfoInterfaceAccountAction::class, 'setMethodInfoMethod' => PaymentSetMethodInfoMethodAction::class, 'setMethodInfoName' => PaymentSetMethodInfoNameAction::class, 'setMethodInfoToken' => PaymentSetMethodInfoTokenAction::class, 'setStatusInterfaceCode' => PaymentSetStatusInterfaceCodeAction::class, 'setStatusInterfaceText' => PaymentSetStatusInterfaceTextAction::class, 'setTransactionCustomField' => PaymentSetTransactionCustomFieldAction::class, 'setTransactionCustomType' => PaymentSetTransactionCustomTypeAction::class, 'setTransactionInterfaceId' => PaymentSetTransactionInterfaceIdAction::class, 'transitionState' => PaymentTransitionStateAction::class])]
    protected PaymentAddInterfaceInteractionAction|PaymentAddTransactionAction|PaymentChangeAmountPlannedAction|PaymentChangeTransactionInteractionIdAction|PaymentChangeTransactionStateAction|PaymentChangeTransactionTimestampAction|PaymentSetAmountPaidAction|PaymentSetAmountRefundedAction|PaymentSetAnonymousIdAction|PaymentSetAuthorizationAction|PaymentSetCustomFieldAction|PaymentSetCustomTypeAction|PaymentSetCustomerAction|PaymentSetExternalIdAction|PaymentSetInterfaceIdAction|PaymentSetKeyAction|PaymentSetMethodInfoAction|PaymentSetMethodInfoCustomFieldAction|PaymentSetMethodInfoCustomTypeAction|PaymentSetMethodInfoInterfaceAccountAction|PaymentSetMethodInfoInterfaceAction|PaymentSetMethodInfoMethodAction|PaymentSetMethodInfoNameAction|PaymentSetMethodInfoTokenAction|PaymentSetStatusInterfaceCodeAction|PaymentSetStatusInterfaceTextAction|PaymentSetTransactionCustomFieldAction|PaymentSetTransactionCustomTypeAction|PaymentSetTransactionInterfaceIdAction|PaymentTransitionStateAction $type;
}
