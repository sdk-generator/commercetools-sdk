<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Approval;

final class Flow extends \CommercetoolsSDK\DTOs\Base\Resource
{
    public const array REQUIRED_FIELDS = [
        'approvals',
        'businessUnit',
        'createdAt',
        'currentTierPendingApprovers',
        'eligibleApprovers',
        'id',
        'lastModifiedAt',
        'order',
        'pendingApprovers',
        'rules',
        'status',
        'version',
    ];

    /**
     * Existing approvals in the Approval Flow.
     */
    public \CommercetoolsSDK\Collections\Approval\FlowApprovalArray $approvals;
    public \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference $businessUnit;
    public \CommercetoolsSDK\DTOs\CreatedBy $createdBy;
    /**
     * Associate Roles required for approval based on the approver hierarchy tiers defined in `rules` only for the currently active tier(s).
     */
    public \CommercetoolsSDK\Collections\Rule\ApproverArray $currentTierPendingApprovers;
    public \CommercetoolsSDK\DTOs\Custom\Fields $custom;
    /**
     * Associate Roles that can approve according to the approver hierarchy tiers defined in `rules`.
     * Associates are allowed to reject even after they have given approval, as long as the current approver hierarchy tier still contains their role.
     */
    public \CommercetoolsSDK\Collections\Rule\ApproverArray $eligibleApprovers;
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
    public \CommercetoolsSDK\DTOs\Order\Reference $order;
    /**
     * Associate Roles required for approval based on the approver hierarchy tiers defined in `rules` across all remaining tiers.
     */
    public \CommercetoolsSDK\Collections\Rule\ApproverArray $pendingApprovers;
    public \CommercetoolsSDK\DTOs\Approval\FlowRejection $rejection;
    /**
     * Approval Rules that matched the [Order](ctp:api:type:Order).
     */
    public \CommercetoolsSDK\Collections\Approval\RuleArray $rules;
    /**
     * Indicates whether the Approval Flow is under review, approved, or rejected.
     */
    public \CommercetoolsSDK\Enums\FlowStatusEnum $status;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'approvals' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->approvals = new \CommercetoolsSDK\Collections\Approval\FlowApprovalArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Approval\FlowApproval::class)) : parent::assignMember($name, $value),
            'businessUnit' => $value instanceof \stdClass ? $this->businessUnit = new \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference($value) : parent::assignMember($name, $value),
            'currentTierPendingApprovers' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->currentTierPendingApprovers = new \CommercetoolsSDK\Collections\Rule\ApproverArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Rule\Approver::class)) : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'eligibleApprovers' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->eligibleApprovers = new \CommercetoolsSDK\Collections\Rule\ApproverArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Rule\Approver::class)) : parent::assignMember($name, $value),
            'pendingApprovers' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->pendingApprovers = new \CommercetoolsSDK\Collections\Rule\ApproverArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Rule\Approver::class)) : parent::assignMember($name, $value),
            'rejection' => $value instanceof \stdClass ? $this->rejection = new \CommercetoolsSDK\DTOs\Approval\FlowRejection($value) : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = \CommercetoolsSDK\Enums\FlowStatusEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
