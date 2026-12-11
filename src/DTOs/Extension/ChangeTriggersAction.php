<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Extension;

final class ChangeTriggersAction extends \CommercetoolsSDK\DTOs\Extension\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'triggers',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * New value to set. Must not be empty.
     */
    public \CommercetoolsSDK\Collections\Extension\TriggerArray $triggers;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'triggers' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->triggers = new \CommercetoolsSDK\Collections\Extension\TriggerArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Extension\Trigger::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
