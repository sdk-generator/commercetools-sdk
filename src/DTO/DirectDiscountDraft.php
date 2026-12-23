<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class DirectDiscountDraft extends DTO
{
    public bool $participateInBestDealSelection;

    #[Discriminator('type', ['customLineItems' => CartDiscountCustomLineItemsTarget::class, 'lineItems' => CartDiscountLineItemsTarget::class, 'multiBuyCustomLineItems' => MultiBuyCustomLineItemsTarget::class, 'multiBuyLineItems' => MultiBuyLineItemsTarget::class, 'pattern' => CartDiscountPatternTarget::class, 'shipping' => CartDiscountShippingCostTarget::class, 'totalPrice' => CartDiscountTotalPriceTarget::class])]
    public CartDiscountCustomLineItemsTarget|CartDiscountLineItemsTarget|CartDiscountPatternTarget|MultiBuyCustomLineItemsTarget|MultiBuyLineItemsTarget|CartDiscountShippingCostTarget|CartDiscountTotalPriceTarget $target;

    #[Discriminator('type', ['absolute' => CartDiscountValueAbsoluteDraft::class, 'fixed' => CartDiscountValueFixedDraft::class, 'giftLineItem' => CartDiscountValueGiftLineItemDraft::class, 'relative' => CartDiscountValueRelativeDraft::class]), Required]
    public CartDiscountValueAbsoluteDraft|CartDiscountValueFixedDraft|CartDiscountValueGiftLineItemDraft|CartDiscountValueRelativeDraft $value;
}
