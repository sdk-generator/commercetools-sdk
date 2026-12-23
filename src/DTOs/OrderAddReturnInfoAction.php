<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\OrderAddReturnInfoActionItems;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class OrderAddReturnInfoAction extends DTO
{
    #[Required]
    public string $action;

    #[Required, Items(min: 1)]
    public OrderAddReturnInfoActionItems $items;

    public string $returnDate;

    public string $returnTrackingId;
}
