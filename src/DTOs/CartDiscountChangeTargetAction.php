<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\DTOs\CartDiscountTarget\{Option6, Option7};
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class CartDiscountChangeTargetAction extends DTO
{
    #[Required]
    public string $action;

    #[Discriminator('type', ['customLineItems' => CartDiscountCustomLineItemsTarget::class, 'lineItems' => CartDiscountLineItemsTarget::class, 'multiBuyCustomLineItems' => MultiBuyCustomLineItemsTarget::class, 'multiBuyLineItems' => MultiBuyLineItemsTarget::class, 'pattern' => CartDiscountPatternTarget::class, 'shipping' => Option6::class, 'totalPrice' => Option7::class]), Required]
    public CartDiscountCustomLineItemsTarget|CartDiscountLineItemsTarget|CartDiscountPatternTarget|MultiBuyCustomLineItemsTarget|MultiBuyLineItemsTarget|Option6|Option7 $target;
}
