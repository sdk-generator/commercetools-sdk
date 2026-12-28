<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Headers\ByProjectKey\InStore\KeyStoreKey\BusinessUnits\ByBusinessUnitId\Associates\ByAssociateId\Get;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Response200 extends Headers
{
    #[Wire('X-DEPRECATION-NOTICE')]
    public string $XDEPRECATIONNOTICE;
}
