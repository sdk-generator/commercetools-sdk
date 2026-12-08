<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Orders;

final class Import extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** POST /{projectKey}/orders/import [operationId: post.by.projectKey.orders.import] */
    /**
     * Create Order by Import
     *
     * Creates an Order without needing to create a Cart first.
     * Importing an Order produces the [Order Imported](ctp:api:type:OrderImportedMessage) Message.
     *
     * Specific Error Codes:
     *
     * - [OutOfStock](ctp:api:type:OutOfStockError)
     * - [CountryNotConfiguredInStore](ctp:api:type:CountryNotConfiguredInStoreError)
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Order\ImportDraft $body): \CommercetoolsSDK\DTOs\Order
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Orders\Import::class)->post($projectKey, $body);
    }
}
