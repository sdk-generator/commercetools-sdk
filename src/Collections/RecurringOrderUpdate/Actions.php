<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\RecurringOrderUpdate;

use \CommercetoolsSDK\DTOs\{
    RecurringOrderRequestOrderNowAction, RecurringOrderSetCustomFieldAction, RecurringOrderSetCustomTypeAction,
    RecurringOrderSetExpiresAtAction, RecurringOrderSetKeyAction, RecurringOrderSetOrderSkipConfigurationAction,
    RecurringOrderSetScheduleAction, RecurringOrderSetStartsAtAction, RecurringOrderSetStateAction,
    RecurringOrderTransitionStateAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['requestOrderNow' => RecurringOrderRequestOrderNowAction::class, 'setCustomField' => RecurringOrderSetCustomFieldAction::class, 'setCustomType' => RecurringOrderSetCustomTypeAction::class, 'setExpiresAt' => RecurringOrderSetExpiresAtAction::class, 'setKey' => RecurringOrderSetKeyAction::class, 'setOrderSkipConfiguration' => RecurringOrderSetOrderSkipConfigurationAction::class, 'setRecurringOrderState' => RecurringOrderSetStateAction::class, 'setSchedule' => RecurringOrderSetScheduleAction::class, 'setStartsAt' => RecurringOrderSetStartsAtAction::class, 'transitionState' => RecurringOrderTransitionStateAction::class])]
    protected RecurringOrderRequestOrderNowAction|RecurringOrderSetCustomFieldAction|RecurringOrderSetCustomTypeAction|RecurringOrderSetExpiresAtAction|RecurringOrderSetKeyAction|RecurringOrderSetOrderSkipConfigurationAction|RecurringOrderSetScheduleAction|RecurringOrderSetStartsAtAction|RecurringOrderSetStateAction|RecurringOrderTransitionStateAction $type;
}
