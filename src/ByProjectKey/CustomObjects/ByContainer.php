<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\CustomObjects;

final class ByContainer extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/custom-objects/{container}/{key} [operationId: delete.by.projectKey.custom-objects.by.container.by.key] */
    /**
     * Delete CustomObject by Container and Key
     */
    public static function deleteByKey(\CommercetoolsSDK\PathParams\ByProjectKey\CustomObjects\ByContainer\ByKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\CustomObjects\ByContainer\ByKey\Delete $query = null): \CommercetoolsSDK\DTOs\CustomObject
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\CustomObjects\ByContainer::class)->deleteByKey($identifier, $query);
    }

    /** GET /{projectKey}/custom-objects/{container}/{key} [operationId: get.by.projectKey.custom-objects.by.container.by.key] */
    /**
     * Get CustomObject by Container and Key
     */
    public static function getByKey(\CommercetoolsSDK\PathParams\ByProjectKey\CustomObjects\ByContainer\ByKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\CustomObjects\ByContainer\ByKey\Get $query = null): \CommercetoolsSDK\DTOs\CustomObject
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\CustomObjects\ByContainer::class)->getByKey($identifier, $query);
    }
}
