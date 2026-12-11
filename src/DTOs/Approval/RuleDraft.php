<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Approval;

final class RuleDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'approvers',
        'name',
        'predicate',
        'requesters',
        'status',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
        'requesters' => [
            'minItems' => 1,
            'uniqueItems' => true,
        ],
    ];

    public \CommercetoolsSDK\DTOs\Approver\HierarchyDraft $approvers;
    /**
     * Description of the Approval Rule.
     */
    public string $description;
    /**
     * User-defined unique identifier of the Approval Rule. Uniqueness is enforced within the Business Unit.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    /**
     * Name of the Approval Rule.
     */
    public string $name;
    /**
     * The [predicate](/api/predicates/predicate-operators) describing the [Orders](ctp:api:type:Order) the Approval Rule should match against.
     */
    public string $predicate;
    /**
     * The [Associate Roles](ctp:api:type:AssociateRole) customers must hold for their Order to require approval.
     */
    public \CommercetoolsSDK\Collections\Rule\RequesterDraftArray $requesters {
        set {
            $this->assigning('requesters', $value);
            $this->requesters = $value;
        }
    }
    public \CommercetoolsSDK\Enums\RuleStatusEnum $status;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'approvers' => $value instanceof \stdClass ? $this->approvers = new \CommercetoolsSDK\DTOs\Approver\HierarchyDraft($value) : parent::assignMember($name, $value),
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'predicate' => is_string($value) ? $this->predicate = $value : parent::assignMember($name, $value),
            'requesters' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->requesters = new \CommercetoolsSDK\Collections\Rule\RequesterDraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Rule\RequesterDraft::class)) : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = \CommercetoolsSDK\Enums\RuleStatusEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
