<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class Graphql extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** POST /{projectKey}/graphql [operationId: post.by.projectKey.graphql] */
    /**
     * GraphQL
     *
     * Execute a GraphQL request.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\GraphQL\Request $body): \CommercetoolsSDK\DTOs\GraphQL\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Graphql::class)->post($projectKey, $body);
    }
}
