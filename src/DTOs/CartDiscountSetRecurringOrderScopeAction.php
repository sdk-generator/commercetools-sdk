<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\DTOs\RecurringOrderScopeDraft\{Option2, Option3, Option4};
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class CartDiscountSetRecurringOrderScopeAction extends DTO
{
    #[Required]
    public string $action;

    #[Discriminator('type', ['AnyOrder' => Option2::class, 'ApplicableRecurrencePolicies' => ApplicableRecurrencePoliciesDraft::class, 'NonRecurringOrdersOnly' => Option3::class, 'RecurringOrdersOnly' => Option4::class]), Required]
    public ApplicableRecurrencePoliciesDraft|Option2|Option3|Option4 $recurringOrderScope;
}
