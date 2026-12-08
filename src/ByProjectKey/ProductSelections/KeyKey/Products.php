<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\ProductSelections\KeyKey;

final class Products extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/product-selections/key={key}/products [operationId: get.by.projectKey.product-selections.key={key}.products] */
    /**
     * Query Products in ProductSelection by Key
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\ProductSelections\KeyKey\Products $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductSelections\KeyKey\Products\Get $query = null): \CommercetoolsSDK\DTOs\Product\SelectionProductPagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductSelections\KeyKey\Products::class)->get($identifier, $query);
    }
}
