<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\Products\ByID;

use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\Product;
use \CommercetoolsSDK\Enums\ByProjectKey\Products\ByID\Images\Post\ContentType;
use \CommercetoolsSDK\Path\ByProjectKey\Products\ByID\Images;
use \CommercetoolsSDK\Query\ByProjectKey\Products\ByID\Images\Post;
use \Psr\Http\Message\StreamInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ImagesApi extends CommercetoolsSDK
{
    public static function postByProjectKeyAndID(
        Images $path,
        string|StreamInterface $body,
        ?Post $query = null,
        ?ContentType $contentType = null,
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
