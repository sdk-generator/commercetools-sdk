<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Path\ByProjectKey\Customers;

use \SDKRuntime\Request\UriParams;

final class PasswordTokenPasswordToken extends UriParams
{
    public string $passwordToken;

    public string $projectKey;
}
