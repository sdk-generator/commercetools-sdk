<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ApproverDisjunctionOr;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class ApproverDisjunction extends DTO
{
    #[Required, Items(min: 1)]
    public ApproverDisjunctionOr $or;
}
