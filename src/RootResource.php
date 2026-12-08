<?php

declare(strict_types=1);

namespace CommercetoolsSDK;

final class RootResource extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey} [operationId: get.by.projectKey] */
    /**
     * Get Project
     */
    public static function getByProjectKey(string $projectKey): \CommercetoolsSDK\DTOs\Project
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\RootResource::class)->getByProjectKey($projectKey);
    }

    /** HEAD /{projectKey} [operationId: head.by.projectKey] */
    /**
     * Check if Project exists
     *
     * Checks if a Project exists for a given `projectKey`. Returns a `200` status if the Project exists, or a `404` status otherwise.
     */
    public static function headByProjectKey(string $projectKey): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\RootResource::class)->headByProjectKey($projectKey);
    }

    /** POST /{projectKey} [operationId: post.by.projectKey] */
    /**
     * Update Project
     */
    public static function postByProjectKey(string $projectKey, \CommercetoolsSDK\DTOs\Project\Update $body): \CommercetoolsSDK\DTOs\Project
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\RootResource::class)->postByProjectKey($projectKey, $body);
    }
}
