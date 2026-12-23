<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class DirectDiscount extends DTO
{
    #[Required]
    public string $id;

    public bool $participateInBestDealSelection;

    #[Discriminator('type', ['customLineItems' => CartDiscountCustomLineItemsTarget::class, 'lineItems' => CartDiscountLineItemsTarget::class, 'multiBuyCustomLineItems' => MultiBuyCustomLineItemsTarget::class, 'multiBuyLineItems' => MultiBuyLineItemsTarget::class, 'pattern' => CartDiscountPatternTarget::class, 'shipping' => CartDiscountShippingCostTarget::class, 'totalPrice' => CartDiscountTotalPriceTarget::class])]
    public CartDiscountCustomLineItemsTarget|CartDiscountLineItemsTarget|CartDiscountPatternTarget|MultiBuyCustomLineItemsTarget|MultiBuyLineItemsTarget|CartDiscountShippingCostTarget|CartDiscountTotalPriceTarget $target;

    #[Discriminator('type', ['absolute' => CartDiscountValueAbsolute::class, 'fixed' => CartDiscountValueFixed::class, 'giftLineItem' => CartDiscountValueGiftLineItem::class, 'relative' => CartDiscountValueRelative::class]), Required]
    public CartDiscountValueAbsolute|CartDiscountValueFixed|CartDiscountValueGiftLineItem|CartDiscountValueRelative $value;
}
