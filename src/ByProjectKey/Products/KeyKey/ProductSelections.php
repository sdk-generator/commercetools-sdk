<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Products\KeyKey;

final class ProductSelections extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/products/key={key}/product-selections [operationId: get.by.projectKey.products.key={key}.product-selections] */
    /**
     * Query Product Selections for Product by Product Key
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\Products\KeyKey\ProductSelections $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Products\KeyKey\ProductSelections\Get $query = null): \CommercetoolsSDK\DTOs\AssignedProduct\SelectionPagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Products\KeyKey\ProductSelections::class)->get($identifier, $query);
    }
}
