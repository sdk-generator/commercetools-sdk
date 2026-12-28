<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ReturnInfoDraftArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderSetReturnInfoAction extends DTO
{
    #[Required]
    public string $action;

    public ReturnInfoDraftArray $items;
}
