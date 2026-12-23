<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\DTOs\CartDiscountTarget\{Option6, Option7};
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class DirectDiscountDraft extends DTO
{
    public bool $participateInBestDealSelection;

    #[Discriminator('type', ['customLineItems' => CartDiscountCustomLineItemsTarget::class, 'lineItems' => CartDiscountLineItemsTarget::class, 'multiBuyCustomLineItems' => MultiBuyCustomLineItemsTarget::class, 'multiBuyLineItems' => MultiBuyLineItemsTarget::class, 'pattern' => CartDiscountPatternTarget::class, 'shipping' => Option6::class, 'totalPrice' => Option7::class])]
    public CartDiscountCustomLineItemsTarget|CartDiscountLineItemsTarget|CartDiscountPatternTarget|MultiBuyCustomLineItemsTarget|MultiBuyLineItemsTarget|Option6|Option7 $target;

    #[Discriminator('type', ['absolute' => CartDiscountValueAbsoluteDraft::class, 'fixed' => CartDiscountValueFixedDraft::class, 'giftLineItem' => CartDiscountValueGiftLineItemDraft::class, 'relative' => CartDiscountValueRelativeDraft::class]), Required]
    public CartDiscountValueAbsoluteDraft|CartDiscountValueFixedDraft|CartDiscountValueGiftLineItemDraft|CartDiscountValueRelativeDraft $value;
}
