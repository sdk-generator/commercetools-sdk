<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\ProductProjections;

final class Suggest extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/product-projections/suggest [operationId: get.by.projectKey.product-projections.suggest] */
    /**
     * Query Suggestions
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductProjections\Suggest\Get $query = null): \CommercetoolsSDK\DTOs\SuggestionResult
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductProjections\Suggest::class)->get($projectKey, $query);
    }
}
