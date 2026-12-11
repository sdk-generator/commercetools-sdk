<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Approver;

/**
 * Describes the order in which [Associates](ctp:api:type:Associate) can approve the matched [Order](ctp:api:type:Order).
 */
final class Hierarchy extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'tiers',
    ];

    protected const array VALIDATION = [
        'tiers' => [
            'minItems' => 1,
            'maxItems' => 5,
        ],
    ];

    /**
     * All of the nested conjunctions must be approved in order for the hierarchy to be considered approved.
     */
    public \CommercetoolsSDK\Collections\Approver\ConjunctionArray $tiers {
        set {
            $this->assigning('tiers', $value);
            $this->tiers = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'tiers' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->tiers = new \CommercetoolsSDK\Collections\Approver\ConjunctionArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Approver\Conjunction::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
