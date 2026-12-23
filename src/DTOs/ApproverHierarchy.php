<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ApproverHierarchyTiers;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class ApproverHierarchy extends DTO
{
    #[Required, Items(min: 1, max: 5)]
    public ApproverHierarchyTiers $tiers;
}
