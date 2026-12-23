<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\ProductTailoring;
use \CommercetoolsSDK\Enums\PostByProjectKeyInStoreKeyStoreKeyProductsKeyProductKeyProductTailoringImagesContentType;
use \CommercetoolsSDK\Path\ProductKeyProjectKeyStoreKeyPath;
use \CommercetoolsSDK\Query\FilenameSkuStagedVariantQuery;
use \Psr\Http\Message\StreamInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class InStoreKeyStoreKeyProductsKeyProductKeyProductTailoringImagesApi extends CommercetoolsSDK
{
    public static function postByProjectKey(
        ProductKeyProjectKeyStoreKeyPath $path,
        string|StreamInterface $body,
        ?FilenameSkuStagedVariantQuery $query = null,
        ?PostByProjectKeyInStoreKeyStoreKeyProductsKeyProductKeyProductTailoringImagesContentType $contentType = null,
        ?Connector $connector = null,
    ): ProductTailoring {
        return self::call(
            method: Methods::POST,
            uri: '/{projectKey}/in-store/key={storeKey}/products/key={productKey}/product-tailoring/images',
            path: $path,
            query: $query,
            body: $body,
            contentType: $contentType->value ?? 'image/jpeg',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_products:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => ProductTailoring::class, 202 => ProductTailoring::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
