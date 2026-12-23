<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    StandalonePriceTiersSetMessagePayloadPreviousTiers, StandalonePriceTiersSetMessagePayloadTiers
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StandalonePriceTiersSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public StandalonePriceTiersSetMessagePayloadPreviousTiers $previousTiers;

    #[Required]
    public StandalonePriceTiersSetMessagePayloadTiers $tiers;
}
