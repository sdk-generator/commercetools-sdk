<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\StagedQuoteState;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedQuoteStateChangedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public StagedQuoteState $oldStagedQuoteState;

    #[Required]
    public StagedQuoteState $stagedQuoteState;
}
