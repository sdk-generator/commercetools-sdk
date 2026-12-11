<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class SetSupplyChannelsAction extends \CommercetoolsSDK\DTOs\Store\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const array VALIDATION = [
        'supplyChannels' => [
            'maxItems' => 100,
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set.
     * If not defined, the Store's `supplyChannels` are unset.
     */
    public \CommercetoolsSDK\Collections\Channel\ResourceIdentifierArray $supplyChannels {
        set {
            $this->assigning('supplyChannels', $value);
            $this->supplyChannels = $value;
        }
    }
}
