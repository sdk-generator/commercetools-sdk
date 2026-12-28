<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\InStore\KeyStoreKey\Products\KeyProductKey\ProductTailoring;

use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\ProductTailoring;
use \CommercetoolsSDK\Enums\ByProjectKey\InStore\KeyStoreKey\Products\KeyProductKey\ProductTailoring\Images\Post\ContentType;
use \CommercetoolsSDK\Path\ByProjectKey\InStore\KeyStoreKey\Products\KeyProductKey\ProductTailoring\Images;
use \CommercetoolsSDK\Query\ByProjectKey\InStore\KeyStoreKey\Products\KeyProductKey\ProductTailoring\Images\Post;
use \Psr\Http\Message\StreamInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ImagesApi extends CommercetoolsSDK
{
    public static function postByProjectKey(
        Images $path,
        string|StreamInterface $body,
        ?Post $query = null,
        ?ContentType $contentType = null,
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
