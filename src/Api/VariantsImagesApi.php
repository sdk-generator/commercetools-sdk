<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTO\Variant;
use \CommercetoolsSDK\Enums\PostByProjectKeyInStoreKeyStoreKeyProductsKeyProductKeyProductTailoringImagesContentType;
use \CommercetoolsSDK\Path\IDProjectKeyPatha240d2a3;
use \CommercetoolsSDK\Query\PostByProjectKeyVariantsByIDImagesQuery;
use \Psr\Http\Message\StreamInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class VariantsImagesApi extends CommercetoolsSDK
{
    public static function postByProjectKeyAndID(
        IDProjectKeyPatha240d2a3 $path,
        string|StreamInterface $body,
        ?PostByProjectKeyVariantsByIDImagesQuery $query = null,
        ?PostByProjectKeyInStoreKeyStoreKeyProductsKeyProductKeyProductTailoringImagesContentType $contentType = null,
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
