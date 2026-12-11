<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class SetDistributionChannelsAction extends \CommercetoolsSDK\DTOs\Store\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const array VALIDATION = [
        'distributionChannels' => [
            'maxItems' => 100,
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set.
     * If not defined, the Store's `distributionChannels` are unset.
     */
    public \CommercetoolsSDK\Collections\Channel\ResourceIdentifierArray $distributionChannels {
        set {
            $this->assigning('distributionChannels', $value);
            $this->distributionChannels = $value;
        }
    }
}
