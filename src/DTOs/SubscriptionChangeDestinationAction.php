<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class SubscriptionChangeDestinationAction extends DTO
{
    #[Required]
    public string $action;

    #[Discriminator('type', ['AzureServiceBus' => AzureServiceBusDestination::class, 'ConfluentCloud' => ConfluentCloudDestination::class, 'EventBridge' => EventBridgeDestination::class, 'EventGrid' => AzureEventGridDestination::class, 'GoogleCloudPubSub' => GoogleCloudPubSubDestination::class, 'IronMQ' => IronMqDestination::class, 'SNS' => SnsDestination::class, 'SQS' => SqsDestination::class]), Required]
    public AzureEventGridDestination|AzureServiceBusDestination|ConfluentCloudDestination|EventBridgeDestination|GoogleCloudPubSubDestination|IronMqDestination|SnsDestination|SqsDestination $destination;
}
