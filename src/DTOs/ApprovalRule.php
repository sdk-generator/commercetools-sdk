<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ApprovalRuleRequesters;
use \CommercetoolsSDK\Enums\ApprovalRuleStatus;
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"requesters":{"uniqueItems":true}}}')]
final class ApprovalRule extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $id;

    #[Required]
    public string $lastModifiedAt;

    #[Required]
    public int $version;

    #[Required]
    public ApproverHierarchy $approvers;

    #[Required]
    public BusinessUnitKeyReference $businessUnit;

    public CreatedBy $createdBy;

    public CustomFields $custom;

    public string $description;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public LastModifiedBy $lastModifiedBy;

    #[Required]
    public string $name;

    #[Required]
    public string $predicate;

    #[Required, Items(min: 1)]
    public ApprovalRuleRequesters $requesters;

    #[Required]
    public ApprovalRuleStatus $status;
}
