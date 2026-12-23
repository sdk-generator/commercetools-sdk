<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class CartDiscountSetRecurringOrderScopeAction extends DTO
{
    #[Required]
    public string $action;

    #[Discriminator('type', ['AnyOrder' => AnyOrderDraft::class, 'ApplicableRecurrencePolicies' => ApplicableRecurrencePoliciesDraft::class, 'NonRecurringOrdersOnly' => NonRecurringOrdersOnlyDraft::class, 'RecurringOrdersOnly' => RecurringOrdersOnlyDraft::class]), Required]
    public ApplicableRecurrencePoliciesDraft|AnyOrderDraft|NonRecurringOrdersOnlyDraft|RecurringOrdersOnlyDraft $recurringOrderScope;
}
