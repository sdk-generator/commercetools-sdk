<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey;

final class ProductSelectionAssignments extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/in-store/key={storeKey}/product-selection-assignments [operationId: get.by.projectKey.in-store.key={storeKey}.product-selection-assignments] */
    /**
     * Query Products assigned to active ProductSelections in Store
     *
     * Queries Product Selection assignments in a specific [Store](ctp:api:type:Store).
     *
     * The response will include duplicate Products whenever more than one active Product Selection of the Store
     * includes a Product. To make clear through which Product Selection a Product is available in the Store
     * the response contains assignments including both the Product and the Product Selection.
     * Only Products of Product Selections that are activated in the Store will be returned.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\ProductSelectionAssignments $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\ProductSelectionAssignments\Get $query = null): \CommercetoolsSDK\DTOs\ProductsInStorePagedQueryResponse
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\ProductSelectionAssignments::class)->get($identifier, $query);
    }
}
