<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Orders;

use \SDKRuntime\Request\UriParams;

final class OrderNumberOrderNumber extends UriParams
{
    public string $associateId;

    public string $businessUnitKey;

    public string $orderNumber;

    public string $projectKey;
}
