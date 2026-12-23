<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\ApproverHierarchyDraftTiers;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class ApproverHierarchyDraft extends DTO
{
    #[Required, Items(min: 1, max: 5)]
    public ApproverHierarchyDraftTiers $tiers;
}
