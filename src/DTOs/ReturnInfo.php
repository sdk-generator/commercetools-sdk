<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ReturnInfoItems;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ReturnInfo extends DTO
{
    #[Required]
    public ReturnInfoItems $items;

    public string $returnDate;

    public string $returnTrackingId;
}
