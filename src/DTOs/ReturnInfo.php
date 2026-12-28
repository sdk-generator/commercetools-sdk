<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ReturnInfo\Items;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ReturnInfo extends DTO
{
    #[Required]
    public Items $items;

    public string $returnDate;

    public string $returnTrackingId;
}
