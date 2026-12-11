<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class Subscription extends \CommercetoolsSDK\DTOs\Base\Resource
{
    public const array REQUIRED_FIELDS = [
        'changes',
        'createdAt',
        'destination',
        'events',
        'format',
        'id',
        'lastModifiedAt',
        'messages',
        'status',
        'version',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    /**
     * Changes subscribed to.
     */
    public \CommercetoolsSDK\Collections\ChangeSubscriptionArray $changes;
    public \CommercetoolsSDK\DTOs\CreatedBy $createdBy;
    public \CommercetoolsSDK\DTOs\Destination $destination;
    /**
     * Events subscribed to.
     */
    public \CommercetoolsSDK\Collections\Event\SubscriptionArray $events;
    public \CommercetoolsSDK\DTOs\Delivery\Format $format;
    /**
     * User-defined unique identifier of the Subscription.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
    /**
     * Messages subscribed to.
     */
    public \CommercetoolsSDK\Collections\Message\SubscriptionArray $messages;
    public \CommercetoolsSDK\Enums\HealthStatusEnum $status;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'changes' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->changes = new \CommercetoolsSDK\Collections\ChangeSubscriptionArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\ChangeSubscription::class)) : parent::assignMember($name, $value),
            'events' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->events = new \CommercetoolsSDK\Collections\Event\SubscriptionArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Event\Subscription::class)) : parent::assignMember($name, $value),
            'format' => $value instanceof \stdClass ? $this->format = new \CommercetoolsSDK\DTOs\Delivery\Format($value) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'messages' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->messages = new \CommercetoolsSDK\Collections\Message\SubscriptionArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Message\Subscription::class)) : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = \CommercetoolsSDK\Enums\HealthStatusEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
