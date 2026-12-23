<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTO\Product;
use \CommercetoolsSDK\Enums\PostByProjectKeyInStoreKeyStoreKeyProductsKeyProductKeyProductTailoringImagesContentType;
use \CommercetoolsSDK\Path\IDProjectKeyPathcad506d5;
use \CommercetoolsSDK\Query\PostByProjectKeyProductsByIDImagesQuery;
use \Psr\Http\Message\StreamInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ProductsImagesApi extends CommercetoolsSDK
{
    public static function postByProjectKeyAndID(
        IDProjectKeyPathcad506d5 $path,
        string|StreamInterface $body,
        ?PostByProjectKeyProductsByIDImagesQuery $query = null,
        ?PostByProjectKeyInStoreKeyStoreKeyProductsKeyProductKeyProductTailoringImagesContentType $contentType = null,
        ?Connector $connector = null,
    ): Product {
        return self::call(
            method: Methods::POST,
            uri: '/{projectKey}/products/{ID}/images',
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
            responses: [200 => Product::class, 202 => Product::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
