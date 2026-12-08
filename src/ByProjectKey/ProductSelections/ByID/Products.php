<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\ProductSelections\ByID;

final class Products extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/product-selections/{ID}/products [operationId: get.by.projectKey.product-selections.by.ID.products] */
    /**
     * Query Products in ProductSelection by ID
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\ProductSelections\ByID\Products $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductSelections\ByID\Products\Get $query = null): \CommercetoolsSDK\DTOs\Product\SelectionProductPagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductSelections\ByID\Products::class)->get($identifier, $query);
    }
}
