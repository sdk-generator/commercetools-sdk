<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class DistributionChannelsChangedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Product distribution Channels that have been added to the [Store](ctp:api:type:Store).
     */
    public \CommercetoolsSDK\Collections\Channel\ReferenceArray $addedDistributionChannels;
    /**
     * Product distribution Channels that have been removed from the [Store](ctp:api:type:Store).
     */
    public \CommercetoolsSDK\Collections\Channel\ReferenceArray $removedDistributionChannels;
}
