<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Approval;

final class FlowUpdate extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'actions',
        'version',
    ];

    /**
     * Update actions to be performed on the [Approval Flow](ctp:api:type:ApprovalFlow).
     */
    public \CommercetoolsSDK\Collections\Approval\FlowUpdateActionArray $actions;
    /**
     * Expected version of the [Approval Flow](ctp:api:type:ApprovalFlow) to which the changes should be applied.
     * If the expected version does not match the actual version, a [ConcurrentModification](ctp:api:type:ConcurrentModificationError) error will be returned.
     * Format: int64
     */
    public int $version;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'actions' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->actions = new \CommercetoolsSDK\Collections\Approval\FlowUpdateActionArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Approval\FlowUpdateAction::class)) : parent::assignMember($name, $value),
            'version' => is_int($value) ? $this->version = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
