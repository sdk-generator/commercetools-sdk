<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\InStore\KeyStoreKey\Customers;

use \SDKRuntime\Request\UriParams;

final class PasswordTokenPasswordToken extends UriParams
{
    public string $passwordToken;

    public string $projectKey;

    public string $storeKey;
}
