<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class DistributionChannelsChangedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    /**
     * Product distribution Channels that have been added to the [Store](ctp:api:type:Store).
     */
    public \CommercetoolsSDK\Collections\Channel\ReferenceArray $addedDistributionChannels;
    /**
     * Product distribution Channels that have been removed from the [Store](ctp:api:type:Store).
     */
    public \CommercetoolsSDK\Collections\Channel\ReferenceArray $removedDistributionChannels;
}
