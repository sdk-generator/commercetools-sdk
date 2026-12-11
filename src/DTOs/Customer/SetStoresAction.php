<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class SetStoresAction extends \CommercetoolsSDK\DTOs\Customer\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'stores',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * ResourceIdentifier of the Stores to set.
     */
    public \CommercetoolsSDK\Collections\Store\ResourceIdentifierArray $stores;
}
