<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits;

use \SDKRuntime\Request\UriParams;

final class ByID extends UriParams
{
    public string $ID;

    public string $associateId;

    public string $projectKey;
}
