<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\ReturnInfo;

use \CommercetoolsSDK\DTOs\{CustomLineItemReturnItem, LineItemReturnItem};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Items extends TypedCollection
{
    #[Discriminator('type', ['CustomLineItemReturnItem' => CustomLineItemReturnItem::class, 'LineItemReturnItem' => LineItemReturnItem::class])]
    protected CustomLineItemReturnItem|LineItemReturnItem $type;
}
