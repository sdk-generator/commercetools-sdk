<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Subscription;

final class SetMessagesAction extends \CommercetoolsSDK\DTOs\Subscription\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set. Can only be unset if either `changes` or `events` is set.
     */
    public \CommercetoolsSDK\Collections\Message\SubscriptionArray $messages;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'messages' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->messages = new \CommercetoolsSDK\Collections\Message\SubscriptionArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Message\Subscription::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
