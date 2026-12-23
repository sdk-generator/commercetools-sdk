<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ApprovalRuleDraftRequesters;
use \CommercetoolsSDK\Enums\ApprovalRuleStatus;
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"requesters":{"uniqueItems":true}}}')]
final class ApprovalRuleDraft extends DTO
{
    #[Required]
    public ApproverHierarchyDraft $approvers;

    public string $description;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    #[Required]
    public string $name;

    #[Required]
    public string $predicate;

    #[Required, Items(min: 1)]
    public ApprovalRuleDraftRequesters $requesters;

    #[Required]
    public ApprovalRuleStatus $status;
}
