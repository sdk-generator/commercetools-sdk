<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ApprovalRule, ApprovalRuleUpdate, ErrorResponse};
use \CommercetoolsSDK\Headers\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules\KeyKey\Get\Response200;
use \CommercetoolsSDK\Headers\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules\KeyKey\Post\Response200 as PostResponse200;
use \CommercetoolsSDK\Path\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules\KeyKey;
use \CommercetoolsSDK\Query\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules\KeyKey\{
    Get, Post
};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class KeyKeyApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndAssociateId(
        KeyKey $path,
        ?Get $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ApprovalRule {
        /** @var ApprovalRule $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/approval-rules/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_approval_rules:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => ApprovalRule::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostResponse200::fromResponse() HTTP 200
     */
    public static function postByProjectKeyAndAssociateId(
        KeyKey $path,
        ApprovalRuleUpdate $body,
        ?Post $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ApprovalRule {
        /** @var ApprovalRule $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/approval-rules/key={key}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_approval_rules:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => ApprovalRule::class, 409 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
