<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\InStore\KeyStoreKey\ProductProjections\KeyKey;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, VariantAttributes as DTOsVariantAttributes};
use \CommercetoolsSDK\Headers\ByProjectKey\InStore\KeyStoreKey\ProductProjections\KeyKey\VariantAttributes\Get\Response200;
use \CommercetoolsSDK\Path\ByProjectKey\InStore\KeyStoreKey\ProductProjections\KeyKey\VariantAttributes;
use \CommercetoolsSDK\Query\ByProjectKey\InStore\KeyStoreKey\ProductProjections\KeyKey\VariantAttributes\Get;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class VariantAttributesApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        VariantAttributes $path,
        Get $query,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): DTOsVariantAttributes {
        /** @var DTOsVariantAttributes $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/in-store/key={storeKey}/product-projections/key={key}/variant-attributes',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_products:' . $path->projectKey,
                        'view_published_products:' . $path->projectKey,
                        'view_products:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => DTOsVariantAttributes::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
