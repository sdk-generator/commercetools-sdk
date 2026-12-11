<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Category;

final class SetStoresWithDescendantsAction extends \CommercetoolsSDK\DTOs\Category\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'stores',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set on the Category and each of its descendant Categories. It replaces the entire set of [Stores](ctp:api:type:Store) assigned to each Category in the subtree.
     *
     * If a Store doesn't exist, a [ReferencedResourceNotFound](ctp:api:type:ReferencedResourceNotFoundError) error is returned.
     *
     * If the Category has a parent Category that is assigned to Stores and `stores` contains a Store the parent isn't assigned to, an [InvalidInput](ctp:api:type:InvalidInputError) error is returned.
     *
     * If the Category has a parent Category that is assigned to Stores and `stores` is empty, an [InvalidInput](ctp:api:type:InvalidInputError) error is returned.
     */
    public \CommercetoolsSDK\Collections\Store\ResourceIdentifierArray $stores;
}
