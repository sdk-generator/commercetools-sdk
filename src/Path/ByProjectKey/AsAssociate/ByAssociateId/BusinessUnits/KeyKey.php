<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits;

use \SDKRuntime\Request\UriParams;

final class KeyKey extends UriParams
{
    public string $associateId;

    public string $key;

    public string $projectKey;
}
