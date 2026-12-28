<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\Variants;

use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{VariantBulkUpdate, VariantBulkUpdateResponse};
use \CommercetoolsSDK\Query\ByProjectKey\Variants\Bulk\Post;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class BulkApi extends CommercetoolsSDK
{
    public static function postByProjectKey(
        string $projectKey,
        VariantBulkUpdate $body,
        ?Post $query = null,
        ?Connector $connector = null,
    ): VariantBulkUpdateResponse {
        /** @var VariantBulkUpdateResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/variants/bulk',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_products:' . $projectKey,
                    ],
                ],
            ],
            responses: [207 => VariantBulkUpdateResponse::class, 400 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
