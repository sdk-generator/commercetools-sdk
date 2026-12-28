<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ApproverDisjunctionArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ApproverConjunction extends DTO
{
    #[Required, Length(min: 1)]
    public ApproverDisjunctionArray $and;
}
