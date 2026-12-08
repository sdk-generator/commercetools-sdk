<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Extensions;

final class Validate extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** POST /{projectKey}/extensions/validate [operationId: post.by.projectKey.extensions.validate] */
    /**
     * Validate Extension
     *
     * Checks an [ExtensionDraft](ctp:api:type:ExtensionDraft) without creating an [Extension](ctp:api:type:Extension). Returns a `200` status if the draft is valid, or the same `400` errors as [Create Extension](ctp:api:endpoint:/{projectKey}/extensions:POST) otherwise.
     *
     * Checks that depend on the Extensions already in the Project are skipped, so a draft that passes can still be rejected by Create Extension:
     *
     * - the maximum number of Extensions in a Project
     * - uniqueness of the `key`
     * - that the Extensions in `dependencies` exist and are triggered by the same resource types and actions, and the depth and cycles of the resulting chain
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Extension\Draft $body): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Extensions\Validate::class)->post($projectKey, $body);
    }
}
