<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ReturnItemDraftArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ReturnInfoDraft extends DTO
{
    #[Required]
    public ReturnItemDraftArray $items;

    public string $returnDate;

    public string $returnTrackingId;
}
