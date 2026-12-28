<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\AsAssociate\ByAssociateId;

use \SDKRuntime\Request\UriParams;

final class BusinessUnits extends UriParams
{
    public string $associateId;

    public string $projectKey;
}
