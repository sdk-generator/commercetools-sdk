<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{SubscriptionDraftChanges, SubscriptionDraftEvents, SubscriptionDraftMessages};
use \CommercetoolsSDK\DTOs\DeliveryFormat\Option2;
use \SDKRuntime\Attributes\{Discriminator, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class SubscriptionDraft extends DTO
{
    public SubscriptionDraftChanges $changes;

    #[Discriminator('type', ['AzureServiceBus' => AzureServiceBusDestination::class, 'ConfluentCloud' => ConfluentCloudDestination::class, 'EventBridge' => EventBridgeDestination::class, 'EventGrid' => AzureEventGridDestination::class, 'GoogleCloudPubSub' => GoogleCloudPubSubDestination::class, 'IronMQ' => IronMqDestination::class, 'SNS' => SnsDestination::class, 'SQS' => SqsDestination::class]), Required]
    public AzureEventGridDestination|AzureServiceBusDestination|ConfluentCloudDestination|EventBridgeDestination|GoogleCloudPubSubDestination|IronMqDestination|SnsDestination|SqsDestination $destination;

    public SubscriptionDraftEvents $events;

    #[Discriminator('type', ['CloudEvents' => CloudEventsFormat::class, 'Platform' => Option2::class])]
    public CloudEventsFormat|Option2 $format;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public SubscriptionDraftMessages $messages;
}
