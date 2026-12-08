<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Orders\Edits\ByID;

final class Apply extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** POST /{projectKey}/orders/edits/{ID}/apply [operationId: post.by.projectKey.orders.edits.by.ID.apply] */
    /**
     * Apply order edit
     *
     * Applying an OrderEdit produces the [OrderEditApplied](ctp:api:type:OrderEditAppliedMessage) Message.
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\Orders\Edits\ByID\Apply $identifier, \CommercetoolsSDK\DTOs\Order\EditApply $body): \CommercetoolsSDK\DTOs\Order\Edit
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Orders\Edits\ByID\Apply::class)->post($identifier, $body);
    }
}
