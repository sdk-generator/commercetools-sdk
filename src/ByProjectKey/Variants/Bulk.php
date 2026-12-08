<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Variants;

final class Bulk extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** POST /{projectKey}/variants/bulk [operationId: post.by.projectKey.variants.bulk] */
    /**
     * Bulk Update Variants
     *
     * Applies update actions to multiple Variants in a single request.
     * Returns a `207 Multi-Status` response with the result for each Variant.
     * Each Variant is updated independently, so some may succeed while others fail.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Variant\BulkUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Variants\Bulk\Post $query = null): \CommercetoolsSDK\DTOs\Variant\BulkUpdate\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Variants\Bulk::class)->post($projectKey, $body, $query);
    }
}
