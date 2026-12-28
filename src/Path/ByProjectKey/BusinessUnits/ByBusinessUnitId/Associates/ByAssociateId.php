<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\BusinessUnits\ByBusinessUnitId\Associates;

use \SDKRuntime\Request\UriParams;

final class ByAssociateId extends UriParams
{
    public string $associateId;

    public string $businessUnitId;

    public string $projectKey;
}
