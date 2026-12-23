<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{BusinessUnitAssociateResponse, ErrorResponse};
use \CommercetoolsSDK\Headers\GetByProjectKeyBusinessUnitsByBusinessUnitIdAssociatesByAssociateIdResponse200Headers;
use \CommercetoolsSDK\Path\AssociateIdBusinessUnitIdProjectKeyPath;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class BusinessUnitsAssociatesApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyBusinessUnitsByBusinessUnitIdAssociatesByAssociateIdResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndBusinessUnitIdAndAssociateId(
        AssociateIdBusinessUnitIdProjectKeyPath $path,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): BusinessUnitAssociateResponse {
        /** @var BusinessUnitAssociateResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/business-units/{businessUnitId}/associates/{associateId}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_business_units:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => BusinessUnitAssociateResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
