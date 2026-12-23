<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\StagedOrderSetReturnInfoActionItems;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderSetReturnInfoAction extends DTO
{
    #[Required]
    public string $action;

    public StagedOrderSetReturnInfoActionItems $items;
}
