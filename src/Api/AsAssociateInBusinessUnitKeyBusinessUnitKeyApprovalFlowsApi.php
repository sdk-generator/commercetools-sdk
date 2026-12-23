<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ApprovalFlow, ApprovalFlowPagedQueryResponse, ApprovalFlowUpdate, ErrorResponse};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyAsAssociateByAssociateIdInBusinessUnitKeyBusinessUnitKeyApprovalFlowsByIDResponse200Headers,
    GetByProjectKeyAsAssociateByAssociateIdInBusinessUnitKeyBusinessUnitKeyApprovalFlowsResponse200Headers,
    PostByProjectKeyAsAssociateByAssociateIdInBusinessUnitKeyBusinessUnitKeyApprovalFlowsByIDResponse200Headers
};
use \CommercetoolsSDK\Path\{
    AssociateIdBusinessUnitKeyProjectKeyPath, IDAssociateIdBusinessUnitKeyProjectKeyPathdb443128
};
use \CommercetoolsSDK\Query\{ExpandQuery5747c32a, VarAZAZ09ExpandLimitOffsetSortWhereWithTotalQueryaa2f095c};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class AsAssociateInBusinessUnitKeyBusinessUnitKeyApprovalFlowsApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyAsAssociateByAssociateIdInBusinessUnitKeyBusinessUnitKeyApprovalFlowsResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndAssociateId(
        AssociateIdBusinessUnitKeyProjectKeyPath $path,
        ?VarAZAZ09ExpandLimitOffsetSortWhereWithTotalQueryaa2f095c $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ApprovalFlowPagedQueryResponse {
        /** @var ApprovalFlowPagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/approval-flows',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_approval_flows:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => ApprovalFlowPagedQueryResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyAsAssociateByAssociateIdInBusinessUnitKeyBusinessUnitKeyApprovalFlowsByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndAssociateIdAndID(
        IDAssociateIdBusinessUnitKeyProjectKeyPathdb443128 $path,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ApprovalFlow {
        /** @var ApprovalFlow $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/approval-flows/{ID}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_approval_flows:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => ApprovalFlow::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyAsAssociateByAssociateIdInBusinessUnitKeyBusinessUnitKeyApprovalFlowsByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKeyAndAssociateIdAndID(
        IDAssociateIdBusinessUnitKeyProjectKeyPathdb443128 $path,
        ApprovalFlowUpdate $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ApprovalFlow {
        /** @var ApprovalFlow $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/approval-flows/{ID}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_approval_flows:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => ApprovalFlow::class, 409 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
