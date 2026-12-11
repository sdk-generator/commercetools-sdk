<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Subscription;

final class SetEventsAction extends \CommercetoolsSDK\DTOs\Subscription\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set. Can only be unset if either `messages` or `changes` is set.
     */
    public \CommercetoolsSDK\Collections\Event\SubscriptionArray $events;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'events' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->events = new \CommercetoolsSDK\Collections\Event\SubscriptionArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Event\Subscription::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
