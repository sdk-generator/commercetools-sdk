<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\{
    RecurrencePolicySetDescriptionAction, RecurrencePolicySetKeyAction, RecurrencePolicySetMinDaysBetweenOrdersAction,
    RecurrencePolicySetNameAction, RecurrencePolicySetScheduleAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class RecurrencePolicyUpdateActions extends TypedCollection
{
    #[Discriminator('action', ['setDescription' => RecurrencePolicySetDescriptionAction::class, 'setKey' => RecurrencePolicySetKeyAction::class, 'setMinDaysBetweenOrders' => RecurrencePolicySetMinDaysBetweenOrdersAction::class, 'setName' => RecurrencePolicySetNameAction::class, 'setSchedule' => RecurrencePolicySetScheduleAction::class])]
    protected RecurrencePolicySetDescriptionAction|RecurrencePolicySetKeyAction|RecurrencePolicySetMinDaysBetweenOrdersAction|RecurrencePolicySetNameAction|RecurrencePolicySetScheduleAction $type;
}
