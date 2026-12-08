<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Products\ByID;

final class ProductSelections extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/products/{ID}/product-selections [operationId: get.by.projectKey.products.by.ID.product-selections] */
    /**
     * Query Product Selections for Product by Product ID
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\Products\ByID\ProductSelections $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Products\ByID\ProductSelections\Get $query = null): \CommercetoolsSDK\DTOs\AssignedProduct\SelectionPagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Products\ByID\ProductSelections::class)->get($identifier, $query);
    }
}
