<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ApproverConjunctionArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ApproverHierarchy extends DTO
{
    #[Required, Length(min: 1, max: 5)]
    public ApproverConjunctionArray $tiers;
}
