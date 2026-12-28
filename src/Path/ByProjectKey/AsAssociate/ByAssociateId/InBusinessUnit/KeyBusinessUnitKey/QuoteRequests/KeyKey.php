<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests;

use \SDKRuntime\Request\UriParams;

final class KeyKey extends UriParams
{
    public string $associateId;

    public string $businessUnitKey;

    public string $key;

    public string $projectKey;
}
