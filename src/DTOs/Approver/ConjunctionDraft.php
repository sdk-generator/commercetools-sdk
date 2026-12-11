<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Approver;

final class ConjunctionDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'and',
    ];

    protected const array VALIDATION = [
        'and' => [
            'minItems' => 1,
            'maxItems' => 10,
        ],
    ];

    /**
     * All of the nested disjunctions must be approved in order for the conjunction to be considered approved.
     */
    public \CommercetoolsSDK\Collections\Approver\DisjunctionDraftArray $and {
        set {
            $this->assigning('and', $value);
            $this->and = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'and' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->and = new \CommercetoolsSDK\Collections\Approver\DisjunctionDraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Approver\DisjunctionDraft::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
