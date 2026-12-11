<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Category;

final class SetStoresAction extends \CommercetoolsSDK\DTOs\Category\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'stores',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set. It replaces the entire set of [Stores](ctp:api:type:Store) assigned to the Category.
     *
     * If the `stores` field contains a Store that you do not have permission for, an [InvalidInput](ctp:api:type:InvalidInputError) error is returned.
     */
    public \CommercetoolsSDK\Collections\Store\ResourceIdentifierArray $stores;
}
