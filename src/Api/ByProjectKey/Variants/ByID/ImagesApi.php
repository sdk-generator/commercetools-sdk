<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\Variants\ByID;

use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\Variant;
use \CommercetoolsSDK\Enums\ByProjectKey\Variants\ByID\Images\Post\ContentType;
use \CommercetoolsSDK\Path\ByProjectKey\Variants\ByID\Images;
use \CommercetoolsSDK\Query\ByProjectKey\Variants\ByID\Images\Post;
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
    ): Variant {
        return self::call(
            method: Methods::POST,
            uri: '/{projectKey}/variants/{ID}/images',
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
            responses: [200 => Variant::class, 202 => Variant::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
