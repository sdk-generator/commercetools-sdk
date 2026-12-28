<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey;

use \SDKRuntime\Request\UriParams;

final class ApprovalRules extends UriParams
{
    public string $associateId;

    public string $businessUnitKey;

    public string $projectKey;
}
