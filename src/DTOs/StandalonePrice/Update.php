<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StandalonePrice;

final class Update extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'actions',
        'version',
    ];

    /**
     * Update actions to be performed on the StandalonePrice.
     */
    public \CommercetoolsSDK\Collections\StandalonePrice\UpdateActionArray $actions;
    /**
     * Expected version of the StandalonePrice on which the changes should be applied.
     * If the expected version does not match the actual version, a [ConcurrentModification](ctp:api:type:ConcurrentModificationError) error will be returned.
     * Format: int64
     */
    public int $version;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'actions' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->actions = new \CommercetoolsSDK\Collections\StandalonePrice\UpdateActionArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\StandalonePrice\UpdateAction::class)) : parent::assignMember($name, $value),
            'version' => is_int($value) ? $this->version = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
