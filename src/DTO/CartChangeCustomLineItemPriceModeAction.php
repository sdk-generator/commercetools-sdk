<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Enums\CustomLineItemPriceMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CartChangeCustomLineItemPriceModeAction extends DTO
{
    #[Required]
    public string $action;

    public string $customLineItemId;

    public string $customLineItemKey;

    #[Required]
    public CustomLineItemPriceMode $mode;
}
