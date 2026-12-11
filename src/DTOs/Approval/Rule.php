<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Approval;

final class Rule extends \CommercetoolsSDK\DTOs\Base\Resource
{
    public const array REQUIRED_FIELDS = [
        'approvers',
        'businessUnit',
        'createdAt',
        'id',
        'lastModifiedAt',
        'name',
        'predicate',
        'requesters',
        'status',
        'version',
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

    public \CommercetoolsSDK\DTOs\Approver\Hierarchy $approvers;
    public \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference $businessUnit;
    public \CommercetoolsSDK\DTOs\CreatedBy $createdBy;
    public \CommercetoolsSDK\DTOs\Custom\Fields $custom;
    /**
     * Description of the Approval Rule.
     */
    public string $description;
    /**
     * User-defined unique identifier of the Approval Rule. Must be unique within a [Business Unit](ctp:api:type:BusinessUnit).
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
    /**
     * Name of the Approval Rule.
     */
    public string $name;
    /**
     * The [Order Predicate](/api/projects/predicates#order-predicates) describing the [Orders](ctp:api:type:Order) the Approval Rule should match against.
     */
    public string $predicate;
    /**
     * The [Associate Roles](ctp:api:type:AssociateRole) customers must hold for their Order to require approval.
     */
    public \CommercetoolsSDK\Collections\Rule\RequesterArray $requesters {
        set {
            $this->assigning('requesters', $value);
            $this->requesters = $value;
        }
    }
    public \CommercetoolsSDK\Enums\RuleStatusEnum $status;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'approvers' => $value instanceof \stdClass ? $this->approvers = new \CommercetoolsSDK\DTOs\Approver\Hierarchy($value) : parent::assignMember($name, $value),
            'businessUnit' => $value instanceof \stdClass ? $this->businessUnit = new \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference($value) : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'predicate' => is_string($value) ? $this->predicate = $value : parent::assignMember($name, $value),
            'requesters' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->requesters = new \CommercetoolsSDK\Collections\Rule\RequesterArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Rule\Requester::class)) : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = \CommercetoolsSDK\Enums\RuleStatusEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
