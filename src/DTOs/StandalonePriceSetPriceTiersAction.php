<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\PriceTierDraftArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StandalonePriceSetPriceTiersAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public PriceTierDraftArray $tiers;
}
