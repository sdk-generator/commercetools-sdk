<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\StagedOrderAddReturnInfoActionItems;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class StagedOrderAddReturnInfoAction extends DTO
{
    #[Required]
    public string $action;

    #[Required, Items(min: 1)]
    public StagedOrderAddReturnInfoActionItems $items;

    public string $returnDate;

    public string $returnTrackingId;
}
