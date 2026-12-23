<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\OrderSetReturnInfoActionItems;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderSetReturnInfoAction extends DTO
{
    #[Required]
    public string $action;

    public OrderSetReturnInfoActionItems $items;
}
