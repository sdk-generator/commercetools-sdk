<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Approver;

final class DisjunctionDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'or',
    ];

    protected const array VALIDATION = [
        'or' => [
            'minItems' => 1,
        ],
    ];

    /**
     * Any of the nested approvers must approve in order for the disjunction to be considered approved.
     */
    public \CommercetoolsSDK\Collections\Rule\ApproverDraftArray $or {
        set {
            $this->assigning('or', $value);
            $this->or = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'or' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->or = new \CommercetoolsSDK\Collections\Rule\ApproverDraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Rule\ApproverDraft::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
