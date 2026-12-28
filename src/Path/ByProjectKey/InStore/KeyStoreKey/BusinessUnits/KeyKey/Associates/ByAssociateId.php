<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\InStore\KeyStoreKey\BusinessUnits\KeyKey\Associates;

use \SDKRuntime\Request\UriParams;

final class ByAssociateId extends UriParams
{
    public string $associateId;

    public string $key;

    public string $projectKey;

    public string $storeKey;
}
