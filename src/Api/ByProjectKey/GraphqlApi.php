<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey;

use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, GraphQLRequest, GraphQLResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class GraphqlApi extends CommercetoolsSDK
{
    public static function postByProjectKey(
        string $projectKey,
        GraphQLRequest $body,
        ?Connector $connector = null,
    ): GraphQLResponse {
        /** @var GraphQLResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/graphql',
            path: new UriParams(['projectKey' => $projectKey]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_products:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => GraphQLResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
