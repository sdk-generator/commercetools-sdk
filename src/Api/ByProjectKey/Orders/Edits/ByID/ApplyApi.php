<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\Orders\Edits\ByID;

use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, OrderEdit, OrderEditApply};
use \CommercetoolsSDK\Path\ByProjectKey\Orders\Edits\ByID\Apply;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ApplyApi extends CommercetoolsSDK
{
    public static function postByProjectKeyAndID(
        Apply $path,
        OrderEditApply $body,
        ?Connector $connector = null,
    ): OrderEdit {
        /** @var OrderEdit $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/orders/edits/{ID}/apply',
            path: $path,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_order_edits:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => OrderEdit::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
