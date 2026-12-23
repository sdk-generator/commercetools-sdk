<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ApproverConjunctionDraftAnd;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class ApproverConjunctionDraft extends DTO
{
    #[Required, Items(min: 1, max: 10)]
    public ApproverConjunctionDraftAnd $and;
}
