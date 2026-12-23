<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class CartDiscountChangeValueAction extends DTO
{
    #[Required]
    public string $action;

    #[Discriminator('type', ['absolute' => CartDiscountValueAbsoluteDraft::class, 'fixed' => CartDiscountValueFixedDraft::class, 'giftLineItem' => CartDiscountValueGiftLineItemDraft::class, 'relative' => CartDiscountValueRelativeDraft::class]), Required]
    public CartDiscountValueAbsoluteDraft|CartDiscountValueFixedDraft|CartDiscountValueGiftLineItemDraft|CartDiscountValueRelativeDraft $value;
}
