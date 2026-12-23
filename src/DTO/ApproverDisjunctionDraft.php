<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\ApproverDisjunctionDraftOr;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class ApproverDisjunctionDraft extends DTO
{
    #[Required, Items(min: 1)]
    public ApproverDisjunctionDraftOr $or;
}
