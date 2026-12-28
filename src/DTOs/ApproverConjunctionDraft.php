<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ApproverDisjunctionDraftArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ApproverConjunctionDraft extends DTO
{
    #[Required, Length(min: 1, max: 10)]
    public ApproverDisjunctionDraftArray $and;
}
