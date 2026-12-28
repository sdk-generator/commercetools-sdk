<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ReturnItemDraftArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class StagedOrderAddReturnInfoAction extends DTO
{
    #[Required]
    public string $action;

    #[Required, Length(min: 1)]
    public ReturnItemDraftArray $items;

    public string $returnDate;

    public string $returnTrackingId;
}
